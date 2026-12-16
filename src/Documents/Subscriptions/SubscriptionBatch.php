<?php

namespace RavenDB\Documents\Subscriptions;

use RavenDB\Constants\DocumentsMetadata;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Identity\GenerateEntityIdOnTheClient;
use RavenDB\Documents\Session\DocumentInfo;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Documents\Session\EntityToJson;
use RavenDB\Documents\Session\InMemoryDocumentSessionOperations;
use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Exceptions\Documents\Subscriptions\SubscriptionClosedException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\RequestExecutor;
use RavenDB\Json\MetadataAsDictionary;
use Throwable;

class SubscriptionBatch
{
    /** @var array<SubscriptionBatchItem> */
    private array $items = [];
    private ?string $lastSentChangeVectorInBatch = null;
    private array $includes = [];
    private array $counterIncludes = [];
    private array $timeSeriesIncludes = [];
    private bool $sessionOpened = false;
    private GenerateEntityIdOnTheClient $generateEntityIdOnTheClient;

    public function __construct(
        private readonly ?string                $className,
        private readonly bool                   $revisions,
        private readonly RequestExecutor        $requestExecutor,
        private readonly DocumentStoreInterface $store,
        private readonly string                 $dbName,
    )
    {
        $this->generateEntityIdOnTheClient = new GenerateEntityIdOnTheClient(
            $this->requestExecutor->getConventions(),
            fn() => throw new IllegalStateException("Shouldn't be generating new ids here")
        );
    }

    /**
     * @return array<SubscriptionBatchItem>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function clearItems(): void
    {
        $this->items = [];
    }

    public function getNumberOfItemsInBatch(): int
    {
        return count($this->items);
    }

    public function getNumberOfIncludes(): int
    {
        return count($this->includes);
    }

    public function getLastSentChangeVectorInBatch(): ?string
    {
        return $this->lastSentChangeVectorInBatch;
    }

    public function openSession(?SessionOptions $options = null): DocumentSessionInterface
    {
        if ($options === null) {
            $options = new SessionOptions();
        } else {
            self::validateSessionOptions($options);
        }

        $options->setDatabase($this->dbName);
        $options->setRequestExecutor($this->requestExecutor);

        if ($this->sessionOpened) {
            throw new IllegalStateException("Session can only be opened once per each Subscription batch");
        }
        $this->sessionOpened = true;

        $session = $this->store->openSession($options);
        $this->loadDataToSession($session);
        return $session;
    }

    private static function validateSessionOptions(SessionOptions $options): void
    {
        if ($options->getDatabase() !== null) {
            throw new IllegalStateException("Cannot set Database when session is opened in subscription.");
        }

        if ($options->getRequestExecutor() !== null) {
            throw new IllegalStateException("Cannot set RequestExecutor when session is opened in subscription.");
        }

        if (!$options->getTransactionMode()->isSingleNode()) {
            throw new IllegalStateException("Cannot set TransactionMode when session is opened in subscription. Only SingleNode mode is supported.");
        }
    }

    private function loadDataToSession(InMemoryDocumentSessionOperations $session): void
    {
        if ($session->noTracking) {
            return;
        }

        foreach ($this->includes as $include) {
            $session->registerIncludes($include);
        }

        foreach ($this->counterIncludes as $counterInclude) {
            $session->registerCountersFromQuery($counterInclude['includes'], $counterInclude['includedCounterNames']);
        }

        foreach ($this->timeSeriesIncludes as $timeSeriesInclude) {
            $session->registerTimeSeries($timeSeriesInclude);
        }

        foreach ($this->items as $item) {
            if ($item->isProjection() || $item->isRevision() || !is_object($item->getResult())) {
                continue;
            }

            $documentInfo = new DocumentInfo();
            $documentInfo->setId($item->getId());
            $documentInfo->setDocument($item->getRawResult());
            $documentInfo->setMetadata($item->getRawMetadata());
            $documentInfo->setMetadataInstance($item->getMetadata());
            $documentInfo->setChangeVector($item->getChangeVector());
            $documentInfo->setEntity($item->getResult());
            $documentInfo->setNewDocument(false);

            $session->registerExternalLoadedIntoTheSession($documentInfo);
        }
    }

    public function initialize(BatchFromServer $batch): void
    {
        $this->sessionOpened = false;
        $this->includes = $batch->includes;
        $this->counterIncludes = $batch->counterIncludes;
        $this->timeSeriesIncludes = $batch->timeSeriesIncludes;
        $this->items = [];

        foreach ($batch->messages as $message) {
            $document = $message['Data'];
            [$metadata, $id, $changeVector] = BatchFromServer::getMetadataFromDocument($document);
            $this->lastSentChangeVectorInBatch = $changeVector;

            $projection = ($metadata[DocumentsMetadata::PROJECTION] ?? false) === true;
            $exception = $message['Exception'] ?? null;

            $instance = null;
            if ($exception === null) {
                $instance = $this->convertDocument($document, $id);
            }

            $this->items[] = new SubscriptionBatchItem(
                $id,
                $changeVector,
                $instance,
                $document,
                $metadata,
                new MetadataAsDictionary($metadata),
                $exception,
                $projection,
                $this->revisions
            );
        }
    }

    private function convertDocument(array $document, string $id): mixed
    {
        if ($this->className === null) {
            return $document;
        }

        try {
            if ($this->revisions) {
                $revision = new Revision();
                $revision->setPrevious($this->convertEntity($document['Previous'] ?? null, $id));
                $revision->setCurrent($this->convertEntity($document['Current'] ?? null, $id));
                return $revision;
            }

            return $this->convertEntity($document, $id);
        } catch (Throwable $e) {
            throw new SubscriptionClosedException(
                "Could not serialize document '" . $id . "' to '" . $this->className . "'. Closing the subscription.",
                false,
                false,
                $e
            );
        }
    }

    private function convertEntity(?array $document, string $id): ?object
    {
        if ($document === null) {
            return null;
        }

        $entity = EntityToJson::convertToEntityStatic($this->className, $id, $document, $this->requestExecutor->getConventions());
        $this->generateEntityIdOnTheClient->trySetIdentity($entity, $id);
        return $entity;
    }
}
