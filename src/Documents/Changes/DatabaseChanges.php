<?php

namespace RavenDB\Documents\Changes;

use Closure;
use RavenDB\Documents\Operations\OperationStatusChange;
use RavenDB\Exceptions\Changes\ChangeProcessingException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\RavenException;
use RavenDB\Exceptions\TimeoutException;
use RavenDB\Http\RequestExecutor;
use RavenDB\Http\ServerNode;
use RavenDB\Http\UpdateTopologyParameters;
use RavenDB\Primitives\EventArgs;
use RavenDB\Type\Duration;
use RavenDB\Utils\StringUtils;
use RavenDB\Utils\WebSocket\WebSocketClient;
use RavenDB\Utils\WebSocket\WebSocketException;
use Throwable;

class DatabaseChanges implements SingleNodeDatabaseChangesInterface
{
    private const CONNECT_TIMEOUT_SECONDS = 15;
    private const CONFIRMATION_TIMEOUT_SECONDS = 15;

    private ?WebSocketClient $client = null;
    private ?ServerNode $serverNode = null;
    private int $commandId = 0;
    /** @var array<string, DatabaseConnectionState> */
    private array $states = [];
    /** @var array<int, array> notifications read while waiting for a confirmation, dispatched by processChanges() */
    private array $pendingNotifications = [];
    private bool $closed = false;

    /** @var Closure[] */
    private array $connectionStatusChangedListeners = [];
    /** @var Closure[] */
    private array $onErrorListeners = [];

    public function __construct(
        private readonly RequestExecutor $requestExecutor,
        private readonly string $database,
        private readonly ?Closure $onClose,
        private readonly ?string $nodeTag
    ) {
    }

    public function isConnected(): bool
    {
        return $this->client?->isOpen() ?? false;
    }

    public function ensureConnectedNow(): static
    {
        $this->assertNotClosed();

        if (!$this->isConnected()) {
            $this->connect();
        }

        return $this;
    }

    public function processChanges(Duration $timeout, ?Closure $until = null): bool
    {
        $deadline = hrtime(true) + $timeout->toNanos();

        $this->ensureConnectedNow();

        while (true) {
            $this->dispatchPendingNotifications();

            if ($until !== null && $until()) {
                return true;
            }

            if ($this->closed || hrtime(true) >= $deadline) {
                return false;
            }

            try {
                $message = $this->receive($deadline);
            } catch (WebSocketException) {
                $this->connect();
                continue;
            }

            if ($message !== null) {
                array_push($this->pendingNotifications, ...$message);
            }
        }
    }

    public function forDocument(string $docId): ChangesObservableInterface
    {
        self::assertNotBlank($docId, 'docId');

        return $this->observable(
            "docs/" . $docId,
            "watch-doc",
            "unwatch-doc",
            $docId,
            DocumentChange::class,
            fn (DocumentChange $change) => strcasecmp($change->getId() ?? '', $docId) === 0
        );
    }

    public function forAllDocuments(): ChangesObservableInterface
    {
        return $this->observable("all-docs", "watch-docs", "unwatch-docs", null, DocumentChange::class);
    }

    public function forOperationId(int $operationId): ChangesObservableInterface
    {
        $this->assertNodeTagForOperations();

        return $this->observable(
            "operations/" . $operationId,
            "watch-operation",
            "unwatch-operation",
            (string) $operationId,
            OperationStatusChange::class,
            fn (OperationStatusChange $change) => $change->getOperationId() === $operationId
        );
    }

    public function forAllOperations(): ChangesObservableInterface
    {
        $this->assertNodeTagForOperations();

        return $this->observable("all-operations", "watch-operations", "unwatch-operations", null, OperationStatusChange::class);
    }

    private function assertNodeTagForOperations(): void
    {
        if ($this->nodeTag === null) {
            throw new IllegalArgumentException('Changes API must be provided a node tag in order to track node-specific operations.');
        }
    }

    public function forDocumentsStartingWith(string $docIdPrefix): ChangesObservableInterface
    {
        self::assertNotBlank($docIdPrefix, 'docIdPrefix');

        return $this->observable(
            "prefixes/" . $docIdPrefix,
            "watch-prefix",
            "unwatch-prefix",
            $docIdPrefix,
            DocumentChange::class,
            fn (DocumentChange $change) => $change->getId() !== null && stripos($change->getId(), $docIdPrefix) === 0
        );
    }

    public function forDocumentsInCollection(string $collectionNameOrClass): ChangesObservableInterface
    {
        self::assertNotBlank($collectionNameOrClass, 'collectionName');

        $collectionName = class_exists($collectionNameOrClass)
            ? $this->requestExecutor->getConventions()->getCollectionName($collectionNameOrClass)
            : $collectionNameOrClass;

        return $this->observable(
            "collections/" . $collectionName,
            "watch-collection",
            "unwatch-collection",
            $collectionName,
            DocumentChange::class,
            fn (DocumentChange $change) => strcasecmp($change->getCollectionName() ?? '', $collectionName) === 0
        );
    }

    public function forIndex(string $indexName): ChangesObservableInterface
    {
        self::assertNotBlank($indexName, 'indexName');

        return $this->observable(
            "indexes/" . $indexName,
            "watch-index",
            "unwatch-index",
            $indexName,
            IndexChange::class,
            fn (IndexChange $change) => strcasecmp($change->getName() ?? '', $indexName) === 0
        );
    }

    public function forAllIndexes(): ChangesObservableInterface
    {
        return $this->observable("all-indexes", "watch-indexes", "unwatch-indexes", null, IndexChange::class);
    }

    public function forAllCounters(): ChangesObservableInterface
    {
        return $this->observable("all-counters", "watch-counters", "unwatch-counters", null, CounterChange::class);
    }

    public function forCounter(string $counterName): ChangesObservableInterface
    {
        self::assertNotBlank($counterName, 'counterName');

        return $this->observable(
            "counter/" . $counterName,
            "watch-counter",
            "unwatch-counter",
            $counterName,
            CounterChange::class,
            fn (CounterChange $change) => strcasecmp($change->getName() ?? '', $counterName) === 0
        );
    }

    public function forCounterOfDocument(string $documentId, string $counterName): ChangesObservableInterface
    {
        self::assertNotBlank($documentId, 'documentId');
        self::assertNotBlank($counterName, 'counterName');

        return $this->observable(
            "document/" . $documentId . "/counter/" . $counterName,
            "watch-document-counter",
            "unwatch-document-counter",
            null,
            CounterChange::class,
            fn (CounterChange $change) => strcasecmp($change->getName() ?? '', $counterName) === 0
                && strcasecmp($change->getDocumentId() ?? '', $documentId) === 0,
            [$documentId, $counterName]
        );
    }

    public function forCountersOfDocument(string $documentId): ChangesObservableInterface
    {
        self::assertNotBlank($documentId, 'documentId');

        return $this->observable(
            "document/" . $documentId . "/counter",
            "watch-document-counters",
            "unwatch-document-counters",
            $documentId,
            CounterChange::class,
            fn (CounterChange $change) => strcasecmp($change->getDocumentId() ?? '', $documentId) === 0
        );
    }

    public function forAllTimeSeries(): ChangesObservableInterface
    {
        return $this->observable("all-timeseries", "watch-all-timeseries", "unwatch-all-timeseries", null, TimeSeriesChange::class);
    }

    public function forTimeSeries(string $timeSeriesName): ChangesObservableInterface
    {
        self::assertNotBlank($timeSeriesName, 'timeSeriesName');

        return $this->observable(
            "timeseries/" . $timeSeriesName,
            "watch-timeseries",
            "unwatch-timeseries",
            $timeSeriesName,
            TimeSeriesChange::class,
            fn (TimeSeriesChange $change) => strcasecmp($change->getName() ?? '', $timeSeriesName) === 0
        );
    }

    public function forTimeSeriesOfDocument(string $documentId, ?string $timeSeriesName = null): ChangesObservableInterface
    {
        self::assertNotBlank($documentId, 'documentId');

        if ($timeSeriesName === null) {
            return $this->observable(
                "document/" . $documentId . "/timeseries",
                "watch-all-document-timeseries",
                "unwatch-all-document-timeseries",
                $documentId,
                TimeSeriesChange::class,
                fn (TimeSeriesChange $change) => strcasecmp($change->getDocumentId() ?? '', $documentId) === 0
            );
        }

        self::assertNotBlank($timeSeriesName, 'timeSeriesName');

        return $this->observable(
            "document/" . $documentId . "/timeseries/" . $timeSeriesName,
            "watch-document-timeseries",
            "unwatch-document-timeseries",
            null,
            TimeSeriesChange::class,
            fn (TimeSeriesChange $change) => strcasecmp($change->getName() ?? '', $timeSeriesName) === 0
                && strcasecmp($change->getDocumentId() ?? '', $documentId) === 0,
            [$documentId, $timeSeriesName]
        );
    }

    public function addConnectionStatusChangedListener(Closure $handler): void
    {
        $this->connectionStatusChangedListeners[] = $handler;
    }

    public function removeConnectionStatusChangedListener(Closure $handler): void
    {
        $this->connectionStatusChangedListeners = array_values(array_filter(
            $this->connectionStatusChangedListeners,
            fn (Closure $listener) => $listener !== $handler
        ));
    }

    public function addOnErrorListener(Closure $handler): void
    {
        $this->onErrorListeners[] = $handler;
    }

    public function removeOnErrorListener(Closure $handler): void
    {
        $this->onErrorListeners = array_values(array_filter(
            $this->onErrorListeners,
            fn (Closure $listener) => $listener !== $handler
        ));
    }

    public function close(): void
    {
        if ($this->closed) {
            return;
        }

        $this->closed = true;

        foreach ($this->states as $state) {
            $state->dispose();
        }
        $this->states = [];
        $this->pendingNotifications = [];

        $this->client?->close();
        $this->client = null;

        $this->invokeConnectionStatusChanged(EventArgs::$EMPTY);

        if ($this->onClose !== null) {
            ($this->onClose)($this);
        }
    }

    /**
     * @internal used by ChangesObservable
     */
    public function ensureSubscribedNow(DatabaseConnectionState $state): void
    {
        $this->assertNotClosed();

        if ($state->isDisposed()) {
            return;
        }

        if (!$this->isConnected()) {
            $this->connect();
        }

        if ($state->getLastException() !== null) {
            throw $state->getLastException();
        }
    }

    /**
     * @internal used by ChangesObservable when its last subscriber is gone
     */
    public function releaseConnectionState(DatabaseConnectionState $state): void
    {
        if (($this->states[$state->name] ?? null) === $state) {
            unset($this->states[$state->name]);
        }
        $state->dispose();

        if ($this->isConnected() && $state->unwatchCommand !== '') {
            try {
                $this->send($state->unwatchCommand, $state->param, $state->values);
            } catch (WebSocketException) {
                // the connection dropped together with all its watches
            }
        }
    }

    /**
     * @internal used by ChangesObservable to subscribe again after its connection state was released
     */
    public function reviveConnectionState(DatabaseConnectionState $state): DatabaseConnectionState
    {
        return $this->getOrAddConnectionState($state->name, $state->watchCommand, $state->unwatchCommand, $state->param, $state->values);
    }

    /**
     * @param class-string<DatabaseChange> $changeClass
     * @param string[]|null $values
     */
    private function observable(
        string $name,
        string $watchCommand,
        string $unwatchCommand,
        ?string $param,
        string $changeClass,
        ?Closure $filter = null,
        ?array $values = null
    ): ChangesObservable {
        $state = $this->getOrAddConnectionState($name, $watchCommand, $unwatchCommand, $param, $values);

        return new ChangesObservable($this, $state, $changeClass, $filter ?? fn () => true);
    }

    /**
     * @param string[]|null $values
     */
    private function getOrAddConnectionState(string $name, string $watchCommand, string $unwatchCommand, ?string $param, ?array $values = null): DatabaseConnectionState
    {
        $this->assertNotClosed();

        if (array_key_exists($name, $this->states)) {
            return $this->states[$name];
        }

        $state = new DatabaseConnectionState($name, $watchCommand, $unwatchCommand, $param, $values);
        $this->states[$name] = $state;

        if ($this->isConnected()) {
            $this->watch($state);
            return $state;
        }

        try {
            $this->connect();
        } catch (Throwable) {
            // stored on the state, thrown by ensureSubscribedNow()
        }

        return $state;
    }

    private function connect(): void
    {
        $this->assertNotClosed();

        $this->client?->close();
        $this->client = null;

        try {
            $node = $this->selectNode();
            $url = strtolower($node->getUrl() . "/databases/" . $this->database . "/changes?throttleConnection=false");
            $url = preg_replace('/^http/', 'ws', $url);

            $this->client = WebSocketClient::connect($url, $this->requestExecutor->getAuthOptions(), self::CONNECT_TIMEOUT_SECONDS);
        } catch (Throwable $e) {
            $this->notifyAboutError($e);
            throw $e;
        }

        foreach ($this->states as $state) {
            $this->watch($state);
        }

        $this->invokeConnectionStatusChanged(OnReconnect::instance());
    }

    private function selectNode(): ServerNode
    {
        if ($this->serverNode !== null && $this->nodeTag !== null) {
            return $this->serverNode;
        }

        $this->requestExecutor->ensureFirstTopologyUpdate();

        $indexAndNode = $this->nodeTag === null || $this->requestExecutor->getConventions()->isDisableTopologyUpdates()
            ? $this->requestExecutor->getPreferredNode()
            : $this->requestExecutor->getRequestedNode($this->nodeTag);

        return $this->serverNode = $indexAndNode->currentNode;
    }

    private function watch(DatabaseConnectionState $state): void
    {
        try {
            $this->send($state->watchCommand, $state->param, $state->values);
            $state->connected();
        } catch (Throwable $e) {
            $state->error($e);
        }
    }

    /**
     * Sends a command and blocks until the server confirms it. Notifications read meanwhile are queued, not dispatched.
     *
     * @param string[]|null $values
     */
    private function send(string $command, ?string $param, ?array $values): void
    {
        if (!$this->isConnected()) {
            throw new WebSocketException('Changes API is not connected.');
        }

        $commandId = ++$this->commandId;
        $payload = ['CommandId' => $commandId, 'Command' => $command, 'Param' => $param];
        if (!empty($values)) {
            $payload['Params'] = $values;
        }

        try {
            $this->client->sendText(json_encode($payload));
        } catch (WebSocketException $e) {
            $this->connectionLost();
            throw $e;
        }

        $deadline = hrtime(true) + self::CONFIRMATION_TIMEOUT_SECONDS * 1_000_000_000;
        $confirmed = false;
        while (!$confirmed) {
            $notifications = $this->receive($deadline);
            if ($notifications === null) {
                throw new TimeoutException("Did not get a confirmation for command #" . $commandId);
            }

            foreach ($notifications as $notification) {
                if (($notification['Type'] ?? null) === 'Confirm') {
                    $confirmed = $confirmed || ($notification['CommandId'] ?? null) === $commandId;
                    continue;
                }
                $this->pendingNotifications[] = $notification;
            }
        }
    }

    /**
     * @return array<int, array>|null decoded notifications of one message, or null on timeout
     */
    private function receive(int $deadline): ?array
    {
        if ($this->client === null) {
            throw new WebSocketException('Changes API is not connected.');
        }

        try {
            $message = $this->client->receive($deadline);
        } catch (WebSocketException $e) {
            $this->connectionLost();
            throw $e;
        }

        if ($message === null) {
            return null;
        }

        $decoded = json_decode($message, true);

        return is_array($decoded) ? array_values(array_filter($decoded, 'is_array')) : [];
    }

    private function connectionLost(): void
    {
        $this->client?->close();
        $this->client = null;

        if ($this->nodeTag === null) {
            $this->serverNode = null;
        }

        $this->invokeConnectionStatusChanged(EventArgs::$EMPTY);
    }

    private function dispatchPendingNotifications(): void
    {
        while (($notification = array_shift($this->pendingNotifications)) !== null) {
            $this->processNotification($notification);
        }
    }

    private function processNotification(array $notification): void
    {
        if (array_key_exists('TopologyChange', $notification)) {
            $this->onSupportedFeatures(ChangesSupportedFeatures::fromJson($notification));
            return;
        }

        $type = $notification['Type'] ?? null;
        $value = $notification['Value'] ?? [];

        $change = match ($type) {
            'Error' => $this->notifyAboutError(new RavenException($notification['Exception'] ?? 'Unknown Changes API error')),
            'Confirm', 'AggressiveCacheChange', null => null,
            'OperationStatusChange' => OperationStatusChange::fromJson($value),
            'DocumentChange' => DocumentChange::fromJson($value),
            'IndexChange' => IndexChange::fromJson($value),
            'CounterChange' => CounterChange::fromJson($value),
            'TimeSeriesChange' => TimeSeriesChange::fromJson($value),
            'TopologyChange' => $this->onTopologyChange(TopologyChange::fromJson($value)),
            default => $this->notifyAboutError(new ChangeProcessingException('Not supported change type: ' . $type)),
        };

        if ($change === null) {
            return;
        }

        foreach ($this->states as $state) {
            $state->send($change);
        }
    }

    private function onSupportedFeatures(ChangesSupportedFeatures $features): void
    {
        if (!$features->topologyChange) {
            return;
        }

        $this->getOrAddConnectionState("Topology", "watch-topology-change", "", "");
        $this->updateTopology($this->serverNode, "watch-topology-change");
    }

    private function onTopologyChange(TopologyChange $topologyChange): null
    {
        $node = new ServerNode();
        $node->setUrl($topologyChange->getUrl());
        $node->setDatabase($topologyChange->getDatabase());

        $this->updateTopology($node, "topology-change-notification");

        return null;
    }

    private function updateTopology(?ServerNode $node, string $debugTag): void
    {
        if ($node === null || $this->requestExecutor->getConventions()->isDisableTopologyUpdates()) {
            return;
        }

        $parameters = new UpdateTopologyParameters($node);
        $parameters->setTimeoutInMs(0);
        $parameters->setForceUpdate(true);
        $parameters->setDebugTag($debugTag);

        try {
            $this->requestExecutor->updateTopologyAsync($parameters);
        } catch (Throwable) {
            // best effort like the C# fire-and-forget update: a failed refresh must not fault the subscriptions
        }
    }

    private function notifyAboutError(Throwable $e): null
    {
        if ($this->closed) {
            return null;
        }

        foreach ($this->onErrorListeners as $listener) {
            $listener($e);
        }

        foreach ($this->states as $state) {
            $state->error($e);
        }

        return null;
    }

    private function invokeConnectionStatusChanged(EventArgs $args): void
    {
        foreach ($this->connectionStatusChangedListeners as $listener) {
            $listener($this, $args);
        }
    }

    private function assertNotClosed(): void
    {
        if ($this->closed) {
            throw new IllegalStateException('DatabaseChanges was closed.');
        }
    }

    private static function assertNotBlank(string $value, string $name): void
    {
        if (StringUtils::isBlank($value)) {
            throw new IllegalArgumentException('Value cannot be null or whitespace: ' . $name);
        }
    }
}
