<?php

namespace RavenDB\Documents\Subscriptions;

use Closure;
use DateTimeImmutable;
use RavenDB\Documents\Commands\GetTcpInfoForRemoteTaskCommand;
use RavenDB\Documents\DocumentStoreBase;
use RavenDB\Exceptions\AllTopologyNodesDownException;
use RavenDB\Exceptions\ClientVersionMismatchException;
use RavenDB\Exceptions\Cluster\NodeIsPassiveException;
use RavenDB\Exceptions\Database\DatabaseDisabledException;
use RavenDB\Exceptions\Database\DatabaseDoesNotExistException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriberErrorException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionChangeVectorUpdateConcurrencyException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionClosedException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionDoesNotBelongToNodeException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionDoesNotExistException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionInUseException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionInvalidStateException;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionMessageTypeException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Exceptions\InvalidNetworkTopologyException;
use RavenDB\Exceptions\RavenException;
use RavenDB\Exceptions\Security\AuthorizationException;
use RavenDB\Exceptions\Sharding\NotSupportedInShardingException;
use RavenDB\Exceptions\TimeoutException;
use RavenDB\Http\ExecuteOptions;
use RavenDB\Http\RequestExecutor;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\Commands\GetTcpInfoCommand;
use RavenDB\ServerWide\Commands\TcpConnectionInfo;
use RavenDB\ServerWide\Tcp\LicensedFeatures;
use RavenDB\ServerWide\Tcp\NegotiationResponse;
use RavenDB\ServerWide\Tcp\OperationTypes;
use RavenDB\ServerWide\Tcp\SupportedFeatures;
use RavenDB\ServerWide\Tcp\TcpConnectionHeaderMessage;
use RavenDB\ServerWide\Tcp\TcpConnectionHeaderResponse;
use RavenDB\ServerWide\Tcp\TcpJsonStream;
use RavenDB\ServerWide\Tcp\TcpNegotiateParameters;
use RavenDB\ServerWide\Tcp\TcpNegotiation;
use RavenDB\Utils\TcpUtils;
use Throwable;

/**
 * Pulls subscription batches over TCP. run() blocks the calling process until the worker stops,
 * so call close() from a batch callback or a listener to stop it.
 */
class SubscriptionWorker
{
    private string $dbName;
    private bool $disposed = false;
    private bool $canceled = false;
    private bool $running = false;
    private ?Closure $subscriber = null;
    private ?TcpJsonStream $stream = null;
    private ?ServerNode $redirectNode = null;
    private ?RequestExecutor $subscriptionLocalRequestExecutor = null;
    private int $forcedTopologyUpdateAttempts = 0;
    private ?int $subscriptionTcpVersion = null;
    private ?DateTimeImmutable $lastConnectionFailure = null;
    private ?DateTimeImmutable $failingSinceUtc = null;
    private SubscriptionWorkerStatus $status;

    /** @var array<Closure(SubscriptionBatch): void> */
    private array $afterAcknowledgment = [];
    /** @var array<Closure(): void> */
    private array $onEstablishedSubscriptionConnection = [];
    /** @var array<Closure(Throwable): void> */
    private array $onSubscriptionConnectionRetry = [];
    /** @var array<Closure(Throwable): void> */
    private array $onUnexpectedSubscriptionError = [];
    /** @var array<Closure(SubscriptionWorker, SubscriptionWorkerStatus): void> */
    private array $onStateChanged = [];
    /** @var array<Closure(SubscriptionWorker): void> */
    private array $onClosed = [];

    public function __construct(
        private readonly SubscriptionWorkerOptions $options,
        private readonly ?string                   $className,
        private readonly bool                      $revisions,
        private readonly DocumentStoreBase         $store,
        ?string                                    $database
    )
    {
        $this->dbName = $store->getEffectiveDatabase($database);
        $this->status = new SubscriptionWorkerStatus(SubscriptionWorkerState::notStarted(), null, new DateTimeImmutable(), null);
    }

    public function getWorkerId(): string
    {
        return $this->options->getWorkerId();
    }

    public function getSubscriptionName(): string
    {
        return $this->options->getSubscriptionName();
    }

    public function getCurrentNodeTag(): ?string
    {
        return $this->redirectNode?->getClusterTag();
    }

    public function getStatus(): SubscriptionWorkerStatus
    {
        return $this->status;
    }

    public function addAfterAcknowledgmentListener(Closure $handler): void
    {
        $this->afterAcknowledgment[] = $handler;
    }

    public function removeAfterAcknowledgmentListener(Closure $handler): void
    {
        $this->afterAcknowledgment = self::without($this->afterAcknowledgment, $handler);
    }

    public function addOnEstablishedSubscriptionConnection(Closure $handler): void
    {
        $this->onEstablishedSubscriptionConnection[] = $handler;
    }

    public function removeOnEstablishedSubscriptionConnection(Closure $handler): void
    {
        $this->onEstablishedSubscriptionConnection = self::without($this->onEstablishedSubscriptionConnection, $handler);
    }

    public function addOnSubscriptionConnectionRetry(Closure $handler): void
    {
        $this->onSubscriptionConnectionRetry[] = $handler;
    }

    public function removeOnSubscriptionConnectionRetry(Closure $handler): void
    {
        $this->onSubscriptionConnectionRetry = self::without($this->onSubscriptionConnectionRetry, $handler);
    }

    public function addOnUnexpectedSubscriptionError(Closure $handler): void
    {
        $this->onUnexpectedSubscriptionError[] = $handler;
    }

    public function removeOnUnexpectedSubscriptionError(Closure $handler): void
    {
        $this->onUnexpectedSubscriptionError = self::without($this->onUnexpectedSubscriptionError, $handler);
    }

    public function addOnStateChanged(Closure $handler): void
    {
        $this->onStateChanged[] = $handler;
    }

    public function removeOnStateChanged(Closure $handler): void
    {
        $this->onStateChanged = self::without($this->onStateChanged, $handler);
    }

    public function addOnClosed(Closure $handler): void
    {
        $this->onClosed[] = $handler;
    }

    private static function without(array $handlers, Closure $handler): array
    {
        return array_values(array_filter($handlers, fn($h) => $h !== $handler));
    }

    /**
     * Stops the worker. Safe to call from a batch callback or a listener: the batch being processed is not acknowledged
     * and run() returns once the current call stack unwinds.
     */
    public function close(): void
    {
        if ($this->disposed) {
            return;
        }

        $this->disposed = true;
        $this->canceled = true;
        $this->closeTcpClient();

        $this->subscriptionLocalRequestExecutor?->close();
        $this->subscriptionLocalRequestExecutor = null;

        if ($this->subscriber === null) {
            $this->setState(SubscriptionWorkerState::stopped());
        }

        foreach ($this->onClosed as $handler) {
            $handler($this);
        }
    }

    /**
     * Blocks until the worker stops: close() was called, the subscription was closed by the server,
     * or a non-recoverable error was thrown.
     *
     * @param Closure(SubscriptionBatch): void $processDocuments
     */
    public function run(Closure $processDocuments): void
    {
        if ($this->running || $this->subscriber !== null) {
            throw new IllegalStateException("The subscription is already running");
        }

        $this->subscriber = $processDocuments;
        $this->running = true;

        try {
            $this->runSubscriptionInternal();
        } catch (Throwable $e) {
            if (!$this->disposed) {
                $this->setState(SubscriptionWorkerState::faulted(), $e);
            }
            throw $e;
        } finally {
            $this->closeTcpClient();
            $this->running = false;
            if (!$this->status->getState()->isFaulted()) {
                $this->setState(SubscriptionWorkerState::stopped());
            }
        }
    }

    private function runSubscriptionInternal(): void
    {
        while (!$this->canceled) {
            try {
                $this->closeTcpClient();
                $this->setState(SubscriptionWorkerState::connecting());
                $this->processSubscription();
            } catch (Throwable $ex) {
                if ($this->canceled) {
                    if (!$this->disposed) {
                        throw $ex;
                    }
                    return;
                }

                [$shouldTryToReconnect, $this->redirectNode] = $this->checkIfShouldReconnectWorker($ex);
                if (!$shouldTryToReconnect) {
                    throw $ex;
                }

                $this->setState(SubscriptionWorkerState::retrying(), $ex);
                usleep($this->options->getTimeToWaitBeforeConnectionRetry()->toMicros());

                if ($this->redirectNode === null) {
                    $this->trySetRedirectNode();
                }

                foreach ($this->onSubscriptionConnectionRetry as $handler) {
                    $handler($ex);
                }
            }
        }
    }

    private function trySetRedirectNode(): void
    {
        $requestExecutor = $this->getRequestExecutor();
        $topologyNodes = $requestExecutor->getTopologyNodes();
        if ($topologyNodes === null || count($topologyNodes) === 0) {
            return;
        }

        try {
            $nextNodeIndex = ($this->forcedTopologyUpdateAttempts++) % count($topologyNodes);
            $this->redirectNode = $requestExecutor->getNodeSelector()
                ->getRequestedNode($topologyNodes[$nextNodeIndex]->getClusterTag())
                ->currentNode;
        } catch (Throwable) {
            // the next connection attempt picks a node by itself
        }
    }

    private function processSubscription(): void
    {
        $stream = $this->connectToServer();
        if ($this->canceled) {
            return;
        }

        $connectionStatus = $stream->readNextObject();
        if ($this->canceled) {
            return;
        }

        if (($connectionStatus['Type'] ?? null) !== 'ConnectionStatus' || ($connectionStatus['Status'] ?? null) !== 'Accepted') {
            $this->assertConnectionState($connectionStatus);
        }

        $this->lastConnectionFailure = null;
        if ($this->canceled) {
            return;
        }

        $this->setState(SubscriptionWorkerState::waitingForDocuments());
        foreach ($this->onEstablishedSubscriptionConnection as $handler) {
            $handler();
        }

        $this->processSubscriptionInternal($stream);
    }

    private function processSubscriptionInternal(TcpJsonStream $stream): void
    {
        $batch = new SubscriptionBatch($this->className, $this->revisions, $this->subscriptionLocalRequestExecutor, $this->store, $this->dbName);

        while (!$this->canceled) {
            $incomingBatch = $this->readSingleSubscriptionBatchFromServer($stream, $batch);
            if ($incomingBatch === null || $this->canceled) {
                return;
            }

            $batch->initialize($incomingBatch);

            $this->setState(SubscriptionWorkerState::processing());
            try {
                ($this->subscriber)($batch);
            } catch (Throwable $ex) {
                $this->handleSubscriberError($ex);
            }

            if ($this->canceled) {
                return;
            }

            $stream->write([
                'ChangeVector' => $batch->getLastSentChangeVectorInBatch(),
                'Type' => 'Acknowledge',
            ]);
            $this->setState(SubscriptionWorkerState::waitingForDocuments());
        }
    }

    private function handleSubscriberError(Throwable $ex): void
    {
        if (!$this->options->isIgnoreSubscriberErrors()) {
            throw new SubscriberErrorException("Subscriber threw an exception in subscription '" . $this->options->getSubscriptionName() . "'", $ex);
        }
    }

    private function readSingleSubscriptionBatchFromServer(TcpJsonStream $stream, SubscriptionBatch $batch): ?BatchFromServer
    {
        $incomingBatch = new BatchFromServer();

        while (!$this->canceled) {
            $receivedMessage = $stream->readNextObject();
            if ($this->canceled) {
                return null;
            }

            switch ($receivedMessage['Type'] ?? null) {
                case 'Data':
                    $incomingBatch->messages[] = $receivedMessage;
                    break;
                case 'Includes':
                    $incomingBatch->includes[] = $receivedMessage['Includes'] ?? [];
                    break;
                case 'CounterIncludes':
                    $incomingBatch->counterIncludes[] = [
                        'includes' => $receivedMessage['CounterIncludes'] ?? [],
                        'includedCounterNames' => $receivedMessage['IncludedCounterNames'] ?? [],
                    ];
                    break;
                case 'TimeSeriesIncludes':
                    $incomingBatch->timeSeriesIncludes[] = $receivedMessage['TimeSeriesIncludes'] ?? [];
                    break;
                case 'EndOfBatch':
                    return $incomingBatch;
                case 'Confirm':
                    foreach ($this->afterAcknowledgment as $handler) {
                        $handler($batch);
                    }
                    $batch->clearItems();
                    $incomingBatch->messages = [];
                    break;
                case 'ConnectionStatus':
                    $this->assertConnectionState($receivedMessage);
                    break;
                case 'Error':
                    throw new IllegalStateException("Connection terminated by server. Exception: " . ($receivedMessage['Exception'] ?? "None"));
                default:
                    throw new IllegalArgumentException("Unrecognized message '" . ($receivedMessage['Type'] ?? '') . "' type received from server");
            }
        }

        return null;
    }

    private function connectToServer(): TcpJsonStream
    {
        $command = new GetTcpInfoForRemoteTaskCommand("Subscription/" . $this->dbName, $this->dbName, $this->options->getSubscriptionName(), true);
        $requestExecutor = $this->getRequestExecutor();

        if ($this->redirectNode !== null) {
            try {
                $this->executeOnNode($requestExecutor, $command, $this->redirectNode);
                $tcpInfo = $command->getResult();
            } catch (ClientVersionMismatchException) {
                $tcpInfo = $this->legacyTryGetTcpInfo($requestExecutor, $this->redirectNode);
            } catch (Throwable $e) {
                $this->redirectNode = null;
                throw $e;
            }
        } else {
            try {
                $requestExecutor->execute($command);
                $tcpInfo = $command->getResult();
                if ($tcpInfo->getNodeTag() !== null) {
                    $this->redirectNode = $this->findTopologyNode($requestExecutor, $tcpInfo->getNodeTag());
                }
            } catch (ClientVersionMismatchException) {
                $tcpInfo = $this->legacyTryGetTcpInfo($requestExecutor, null);
            }
        }

        $result = TcpUtils::connectSecuredTcpSocket(
            $tcpInfo,
            $tcpInfo->getCertificate(),
            $requestExecutor->getAuthOptions(),
            fn(string $url, TcpConnectionInfo $info, TcpJsonStream $stream) => $this->negotiateProtocolVersionForSubscription($url, $info, $stream),
            $this->options->getConnectionStreamTimeout()
        );

        $this->stream = $result->stream;
        $supportedFeatures = $result->supportedFeatures;

        if ($supportedFeatures->getProtocolVersion() <= 0) {
            throw new IllegalStateException(
                $this->options->getSubscriptionName() . ": TCP negotiation resulted with an invalid protocol version:" . $supportedFeatures->getProtocolVersion()
            );
        }

        if ($supportedFeatures->isDataCompression()) {
            throw new IllegalStateException($this->options->getSubscriptionName() . ": the server enabled TCP compression, which this client does not support");
        }

        $this->stream->write($this->options->toJson());

        $this->setLocalRequestExecutor($command->getRequestedNode()?->getUrl() ?? $requestExecutor->getUrl());

        return $this->stream;
    }

    private function negotiateProtocolVersionForSubscription(string $chosenUrl, TcpConnectionInfo $tcpInfo, TcpJsonStream $stream): SupportedFeatures
    {
        $parameters = new TcpNegotiateParameters(
            OperationTypes::subscription(),
            $this->subscriptionTcpVersion ?? TcpConnectionHeaderMessage::SUBSCRIPTION_TCP_VERSION,
            $this->dbName,
            $chosenUrl,
            fn(?string $destinationUrl) => $this->readServerResponseAndGetVersion($stream, $destinationUrl),
            $this->getCurrentNodeTag(),
            $tcpInfo->getServerId(),
            null,
            null,
            new LicensedFeatures(false)
        );

        return TcpNegotiation::negotiateProtocolVersion($stream, $parameters);
    }

    private function readServerResponseAndGetVersion(TcpJsonStream $stream, ?string $destinationUrl): NegotiationResponse
    {
        $reply = TcpConnectionHeaderResponse::fromArray($stream->readNextObject());
        $status = $reply->getStatus();

        if ($status->isAuthorizationFailed()) {
            throw new AuthorizationException("Cannot access database " . $this->dbName . " because " . $reply->getMessage());
        }

        if ($status->isTcpVersionMismatch() && $reply->getVersion() == TcpNegotiation::OUT_OF_RANGE_STATUS) {
            $stream->write([
                'DatabaseName' => $this->dbName,
                'Operation' => OperationTypes::drop()->getValue(),
                'OperationVersion' => TcpConnectionHeaderMessage::getOperationTcpVersion(OperationTypes::drop()),
                'Info' => "Couldn't agree on subscription TCP version ours:" . TcpConnectionHeaderMessage::SUBSCRIPTION_TCP_VERSION . " theirs:" . $reply->getVersion(),
            ]);
            throw new IllegalStateException("Can't connect to database " . $this->dbName . " because: " . $reply->getMessage());
        }

        if ($status->isInvalidNetworkTopology()) {
            throw new InvalidNetworkTopologyException("Failed to connect to url " . $destinationUrl . " because: " . $reply->getMessage());
        }

        return new NegotiationResponse($reply->getVersion(), $reply->getLicensedFeatures());
    }

    private function legacyTryGetTcpInfo(RequestExecutor $requestExecutor, ?ServerNode $node): TcpConnectionInfo
    {
        $command = new GetTcpInfoCommand("Subscription/" . $this->dbName, $this->dbName);
        try {
            if ($node !== null) {
                $this->executeOnNode($requestExecutor, $command, $node);
            } else {
                $requestExecutor->execute($command);
            }
        } catch (Throwable $e) {
            $this->redirectNode = null;
            throw $e;
        }

        return $command->getResult();
    }

    private function executeOnNode(RequestExecutor $requestExecutor, $command, ServerNode $node): void
    {
        $options = new ExecuteOptions();
        $options->setChosenNode($node);
        $options->setNodeIndex(null);
        $options->setShouldRetry(false);
        $requestExecutor->execute($command, null, $options);
    }

    private function findTopologyNode(RequestExecutor $requestExecutor, string $nodeTag): ?ServerNode
    {
        foreach ($requestExecutor->getTopologyNodes() ?? [] as $node) {
            if ($node->getClusterTag() === $nodeTag) {
                return $node;
            }
        }
        return null;
    }

    private function assertConnectionState(array $connectionStatus): void
    {
        $type = $connectionStatus['Type'] ?? null;
        $exception = $connectionStatus['Exception'] ?? null;
        $message = $connectionStatus['Message'] ?? null;
        $data = $connectionStatus['Data'] ?? null;
        $subscriptionName = $this->options->getSubscriptionName();

        if ($type === 'Error') {
            if ($exception !== null && str_contains($exception, 'DatabaseDoesNotExistException')) {
                throw new DatabaseDoesNotExistException("Database '" . $this->dbName . "' does not exist. " . $message);
            }
            if ($exception !== null && str_contains($exception, 'NotSupportedInShardingException')) {
                throw new NotSupportedInShardingException($message ?? '');
            }
            if ($exception !== null && str_contains($exception, 'DatabaseDisabledException')) {
                throw new DatabaseDisabledException($message ?? '');
            }
        }

        if ($type !== 'ConnectionStatus') {
            $error = "Server returned illegal type message when expecting connection status, was: " . $type;
            if ($type === 'Error') {
                $error .= ". Exception: " . $exception;
            }
            throw new SubscriptionMessageTypeException($error);
        }

        switch ($connectionStatus['Status'] ?? null) {
            case 'Accepted':
                return;
            case 'InUse':
                throw new SubscriptionInUseException(
                    "Subscription With Id '" . $subscriptionName . "' cannot be opened, because it's in use and the connection strategy is " . $this->options->getStrategy()
                );
            case 'Closed':
                throw new SubscriptionClosedException(
                    "Subscription With Id '" . $subscriptionName . "' was closed.  " . $exception,
                    (bool)($data['CanReconnect'] ?? false),
                    (bool)($data['NoDocsLeft'] ?? false)
                );
            case 'Invalid':
                throw new SubscriptionInvalidStateException(
                    "Subscription With Id '" . $subscriptionName . "' cannot be opened, because it is in invalid state. " . $exception
                );
            case 'NotFound':
                throw new SubscriptionDoesNotExistException(
                    "Subscription With Id '" . $subscriptionName . "' cannot be opened, because it does not exist. " . $exception
                );
            case 'Redirect':
                $this->throwRedirect($data, $exception);
            case 'ConcurrencyReconnect':
                throw new SubscriptionChangeVectorUpdateConcurrencyException($message ?? '');
            default:
                throw new IllegalArgumentException(
                    "Subscription '" . $subscriptionName . "' could not be opened, reason: " . ($connectionStatus['Status'] ?? '')
                );
        }
    }

    private function throwRedirect(?array $data, ?string $exception): never
    {
        if ($this->options->getStrategy()->isWaitForFree()) {
            $registerConnectionDurationInTicks = $data['RegisterConnectionDurationInTicks'] ?? null;
            if (is_int($registerConnectionDurationInTicks)
                && intdiv($registerConnectionDurationInTicks, 10_000) >= $this->options->getMaxErroneousPeriod()->toMillis()) {
                $this->lastConnectionFailure = null;
            }
        }

        $appropriateNode = $data['RedirectedTag'] ?? null;
        $currentNode = $data['CurrentTag'] ?? null;

        $reasons = [];
        foreach ($data['Reasons'] ?? [] as $item) {
            if (is_array($item) && count($item) == 1) {
                $reasons[array_key_first($item)] = (string)reset($item);
            }
        }

        $reasonsText = implode(PHP_EOL, array_map(fn($tag, $reason) => $tag . ":" . $reason, array_keys($reasons), $reasons));
        $redirect = new SubscriptionDoesNotBelongToNodeException(
            "Subscription With Id '" . $this->options->getSubscriptionName() . "' cannot be processed by current node '" . $currentNode
            . "', it will be redirected to " . $appropriateNode . "]" . PHP_EOL . "Reasons:" . $reasonsText,
            new SubscriptionDoesNotBelongToNodeException($exception ?? '')
        );
        $redirect->setAppropriateNode($appropriateNode);
        $redirect->setReasons($reasons);
        throw $redirect;
    }

    /**
     * @return array{0: bool, 1: ?ServerNode} should try to reconnect, node to redirect to
     */
    private function checkIfShouldReconnectWorker(Throwable $ex): array
    {
        if ($ex instanceof SubscriptionDoesNotBelongToNodeException) {
            if ($ex->getAppropriateNode() === null) {
                $this->assertLastConnectionFailure();
                return [true, null];
            }

            $nodeToRedirectTo = $this->findTopologyNode($this->getRequestExecutor(), $ex->getAppropriateNode());
            if ($nodeToRedirectTo === null) {
                throw new IllegalStateException(
                    "Could not redirect to " . $ex->getAppropriateNode() . ", because it was not found in local topology, even after retrying",
                    $ex
                );
            }

            return [true, $nodeToRedirectTo];
        }

        if ($ex instanceof DatabaseDisabledException || $ex instanceof AllTopologyNodesDownException) {
            $this->assertLastConnectionFailure();
            return [true, $this->redirectNode];
        }

        if ($ex instanceof NodeIsPassiveException) {
            return [true, null];
        }

        if ($ex instanceof SubscriptionChangeVectorUpdateConcurrencyException) {
            return [true, $this->redirectNode];
        }

        if ($ex instanceof SubscriptionClosedException) {
            if ($ex->isCanReconnect()) {
                return [true, $this->redirectNode];
            }
            $this->canceled = true;
            return [false, $this->redirectNode];
        }

        if ($ex instanceof SubscriptionInUseException
            || $ex instanceof SubscriptionDoesNotExistException
            || $ex instanceof SubscriptionInvalidStateException
            || $ex instanceof DatabaseDoesNotExistException
            || $ex instanceof AuthorizationException
            || $ex instanceof SubscriberErrorException
            || $ex instanceof NotSupportedInShardingException) {
            $this->canceled = true;
            return [false, $this->redirectNode];
        }

        if ($ex instanceof RavenException && !self::isTransientError($ex)) {
            $this->canceled = true;
            return [false, $this->redirectNode];
        }

        foreach ($this->onUnexpectedSubscriptionError as $handler) {
            $handler($ex);
        }
        $this->assertLastConnectionFailure();
        return [true, $this->redirectNode];
    }

    /**
     * PHP reports lost connections, timeouts and protocol violations with these generic types,
     * which C# throws as non Raven exceptions and therefore retries.
     */
    private static function isTransientError(RavenException $ex): bool
    {
        return $ex instanceof SubscriptionMessageTypeException
            || $ex instanceof TimeoutException
            || get_class($ex) === IllegalStateException::class
            || get_class($ex) === IllegalArgumentException::class
            || ($ex->getPrevious() !== null && !$ex->getPrevious() instanceof RavenException);
    }

    private function assertLastConnectionFailure(): void
    {
        $now = new DateTimeImmutable();
        if ($this->lastConnectionFailure === null) {
            $this->lastConnectionFailure = $now;
            return;
        }

        $failingForMillis = ($now->format('U.u') - $this->lastConnectionFailure->format('U.u')) * 1000;
        if ($failingForMillis > $this->options->getMaxErroneousPeriod()->toMillis()) {
            throw new SubscriptionInvalidStateException(
                "Subscription connection was in invalid state for more than " . $this->options->getMaxErroneousPeriod()->format() . " and therefore will be terminated"
            );
        }
    }

    private function setState(SubscriptionWorkerState $state, ?Throwable $exception = null): void
    {
        $now = new DateTimeImmutable();

        if ($state->isWaitingForDocuments() || $state->isProcessing()) {
            $this->failingSinceUtc = null;
        } elseif ($state->isRetrying() || $state->isFaulted()) {
            $this->failingSinceUtc ??= $now;
        }

        $current = $this->status;
        if ($current->getState()->getValue() === $state->getValue()
            && $current->getException() === $exception
            && $current->getFailingSinceUtc() == $this->failingSinceUtc) {
            return;
        }

        $this->status = new SubscriptionWorkerStatus($state, $exception, $now, $this->failingSinceUtc);

        foreach ($this->onStateChanged as $handler) {
            try {
                $handler($this, $this->status);
            } catch (Throwable) {
                // a listener must not break the worker
            }
        }
    }

    private function closeTcpClient(): void
    {
        $this->stream?->close();
        $this->stream = null;
    }

    private function getRequestExecutor(): RequestExecutor
    {
        return $this->store->getRequestExecutor($this->dbName);
    }

    private function setLocalRequestExecutor(string $url): void
    {
        $old = $this->subscriptionLocalRequestExecutor;
        $this->subscriptionLocalRequestExecutor = RequestExecutor::createForSingleNodeWithoutConfigurationUpdates(
            $url,
            $this->dbName,
            $this->store->getAuthOptions(),
            $this->store->getConventions()
        );
        $this->store->registerEvents($this->subscriptionLocalRequestExecutor);
        $old?->close();
    }
}
