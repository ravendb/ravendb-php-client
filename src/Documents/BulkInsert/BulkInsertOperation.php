<?php

namespace RavenDB\Documents\BulkInsert;

use RavenDB\Constants\DocumentsMetadata;
use RavenDB\Constants\Headers;
use RavenDB\Documents\Commands\GetNextOperationIdCommand;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Identity\GenerateEntityIdOnTheClient;
use RavenDB\Documents\Operations\GetOperationStateCommand;
use RavenDB\Documents\Operations\OperationStatus;
use RavenDB\Documents\Session\EntityToJson;
use RavenDB\Documents\Session\MetadataDictionaryInterface;
use RavenDB\Documents\TimeSeries\TimeSeriesOperations;
use RavenDB\Exceptions\Documents\BulkInsert\BulkInsertAbortedException;
use RavenDB\Exceptions\Documents\BulkInsert\BulkInsertInvalidOperationException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\UnsupportedOperationException;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Http\RequestExecutor;
use RavenDB\Utils\StringUtils;
use Throwable;

/**
 * Sends the commands in batches: each batch is a separate bulk_insert request sent once it reaches MAX_BATCH_SIZE, and the rest is sent on close().
 */
class BulkInsertOperation
{
    private const MAX_BATCH_SIZE = 1024 * 1024;
    private const MAX_COUNTERS_IN_BATCH = 1024;

    private DocumentConventions $conventions;
    private RequestExecutor $requestExecutor;
    private GenerateEntityIdOnTheClient $generateEntityIdOnTheClient;
    private BulkInsertOptions $options;

    private string $buffer = '';
    private ?string $countersId = null;
    private array $counterOperations = [];
    private bool $timeSeriesInProgress = false;
    private bool $aborted = false;
    private bool $closed = false;

    public function __construct(?string $database, DocumentStoreInterface $store, ?BulkInsertOptions $options = null)
    {
        if (empty($database)) {
            throw new BulkInsertInvalidOperationException(
                "Cannot start bulk insert operation without specifying a name of a database to operate on. "
                . "Database name can be passed as an argument when bulk insert is being created or default database can be defined using 'DocumentStore::setDatabase' method."
            );
        }

        $this->options = $options ?? new BulkInsertOptions();
        $this->conventions = $store->getConventions();
        $this->requestExecutor = $store->getRequestExecutor($database);
        $this->generateEntityIdOnTheClient = new GenerateEntityIdOnTheClient(
            $this->conventions,
            fn(object $entity) => $this->conventions->generateDocumentId($database, $entity)
        );
    }

    public function store(object $entity, ?string $id = null, ?MetadataDictionaryInterface $metadata = null): void
    {
        $this->assertCanWrite();
        $this->assertNoTimeSeriesInProgress();

        $metadataArray = $metadata?->toSimpleArray() ?? [];
        $id ??= $metadataArray[DocumentsMetadata::ID] ?? $this->getId($entity);
        self::verifyValidId($id);

        if (!array_key_exists(DocumentsMetadata::COLLECTION, $metadataArray)) {
            $collection = $this->conventions->getCollectionName($entity);
            if ($collection !== null) {
                $metadataArray[DocumentsMetadata::COLLECTION] = $collection;
            }
        }
        if (!array_key_exists(DocumentsMetadata::RAVEN_PHP_TYPE, $metadataArray)) {
            $phpType = $this->conventions->getPhpClassName($entity);
            if ($phpType !== null) {
                $metadataArray[DocumentsMetadata::RAVEN_PHP_TYPE] = $phpType;
            }
        }

        $document = EntityToJson::convertEntityToJsonStatic($entity, $this->conventions, null);
        $document[DocumentsMetadata::KEY] = $metadataArray;

        $this->endCountersCommandIfNeeded();
        $this->writeCommand(['Id' => $id, 'Type' => 'PUT', 'Document' => $document]);
    }

    public function countersFor(?string $id): CountersBulkInsert
    {
        self::assertDocumentId($id);
        return new CountersBulkInsert($this, $id);
    }

    public function timeSeriesFor(?string $id, ?string $name): TimeSeriesBulkInsert
    {
        self::assertDocumentId($id);
        self::validateTimeSeriesName($name);
        $this->startTimeSeries();
        return new TimeSeriesBulkInsert($this, $id, $name, $this->conventions->bulkInsert()->getTimeSeriesBatchSize());
    }

    public function typedTimeSeriesFor(string $className, ?string $id, ?string $name = null): TypedTimeSeriesBulkInsert
    {
        self::assertDocumentId($id);
        $name ??= TimeSeriesOperations::getTimeSeriesName($className, $this->conventions);
        self::validateTimeSeriesName($name);
        $this->startTimeSeries();
        return new TypedTimeSeriesBulkInsert($this, $className, $id, $name, $this->conventions->bulkInsert()->getTimeSeriesBatchSize());
    }

    public function attachmentsFor(?string $id): AttachmentsBulkInsert
    {
        self::assertDocumentId($id);
        return new AttachmentsBulkInsert($this, $id);
    }

    public function abort(): void
    {
        $this->aborted = true;
        $this->buffer = '';
        $this->countersId = null;
        $this->counterOperations = [];
    }

    public function close(): void
    {
        if ($this->closed || $this->aborted) {
            return;
        }

        $this->assertNoTimeSeriesInProgress();
        $this->endCountersCommandIfNeeded();
        $this->sendBatch();
        $this->closed = true;
    }

    /**
     * @internal use countersFor()
     */
    public function incrementCounter(string $id, string $name, int $delta): void
    {
        $this->assertCanWrite();
        $this->assertNoTimeSeriesInProgress();

        if ($this->countersId !== null
            && (strcasecmp($this->countersId, $id) !== 0 || count($this->counterOperations) >= self::MAX_COUNTERS_IN_BATCH)) {
            $this->endCountersCommandIfNeeded();
        }

        $this->countersId = $id;
        $this->counterOperations[] = ['Type' => 'Increment', 'CounterName' => $name, 'Delta' => $delta];
    }

    /**
     * @internal use attachmentsFor()
     */
    public function storeAttachment(string $id, string $name, string $bytes, ?string $contentType): void
    {
        $this->assertCanWrite();
        $this->assertNoTimeSeriesInProgress();
        $this->endCountersCommandIfNeeded();

        $command = ['Id' => $id, 'Type' => 'AttachmentPUT', 'Name' => $name];
        if ($contentType !== null) {
            $command['ContentType'] = $contentType;
        }
        $command['ContentLength'] = strlen($bytes);

        $this->write(self::toJson($command) . $bytes);
    }

    /**
     * @internal use timeSeriesFor()
     */
    public function writeTimeSeriesAppends(string $id, string $name, array $appends): void
    {
        $this->assertCanWrite();

        $this->writeCommand([
            'Id' => $id,
            'Type' => 'TimeSeriesBulkInsert',
            'TimeSeries' => ['Name' => $name, 'TimeFormat' => 'UnixTimeInMs', 'Appends' => $appends],
        ]);
    }

    /**
     * @internal use TimeSeriesBulkInsertBase::close()
     */
    public function endTimeSeries(): void
    {
        $this->timeSeriesInProgress = false;
    }

    /**
     * @internal
     */
    public function assertCanWrite(): void
    {
        if ($this->aborted) {
            throw new BulkInsertAbortedException("Bulk insert was aborted.");
        }
        if ($this->closed) {
            throw new BulkInsertInvalidOperationException("Bulk insert was already closed.");
        }
    }

    private function assertNoTimeSeriesInProgress(): void
    {
        if ($this->timeSeriesInProgress) {
            throw new BulkInsertInvalidOperationException("There is an already running time series operation, did you forget to close it?");
        }
    }

    private function startTimeSeries(): void
    {
        $this->assertCanWrite();
        $this->assertNoTimeSeriesInProgress();
        $this->endCountersCommandIfNeeded();
        $this->timeSeriesInProgress = true;
    }

    private function endCountersCommandIfNeeded(): void
    {
        if ($this->countersId === null) {
            return;
        }

        $id = $this->countersId;
        $operations = $this->counterOperations;
        $this->countersId = null;
        $this->counterOperations = [];

        $this->writeCommand([
            'Id' => $id,
            'Type' => 'Counters',
            'Counters' => ['DocumentId' => $id, 'Operations' => $operations],
        ]);
    }

    private function writeCommand(array $command): void
    {
        $this->write(self::toJson($command));
    }

    private function write(string $data): void
    {
        $this->buffer .= ($this->buffer === '' ? '' : ',') . $data;

        if (strlen($this->buffer) >= self::MAX_BATCH_SIZE) {
            $this->sendBatch();
        }
    }

    private function sendBatch(): void
    {
        if ($this->buffer === '') {
            return;
        }

        $body = '[' . $this->buffer . ']';
        $this->buffer = '';

        $getIdCommand = new GetNextOperationIdCommand();
        $this->requestExecutor->execute($getIdCommand);
        $operationId = $getIdCommand->getResult();
        $nodeTag = $getIdCommand->getNodeTag();

        try {
            $this->requestExecutor->execute(new BulkInsertCommand(
                $operationId,
                $body,
                $nodeTag,
                $this->options->isUseCompression(),
                $this->options->isSkipOverwriteIfUnchanged()
            ));
        } catch (Throwable $e) {
            $this->aborted = true;
            throw $this->getExceptionFromOperation($operationId, $nodeTag)
                ?? new BulkInsertAbortedException("Failed to execute bulk insert", $e);
        }
    }

    private function getExceptionFromOperation(int $operationId, ?string $nodeTag): ?BulkInsertAbortedException
    {
        try {
            $stateCommand = new GetOperationStateCommand($operationId, $nodeTag);
            $this->requestExecutor->execute($stateCommand);
            $state = $stateCommand->getResult();
        } catch (Throwable) {
            return null;
        }

        if ($state?->getStatus() !== OperationStatus::Faulted) {
            return null;
        }

        return new BulkInsertAbortedException($state->getRawResult()['Error'] ?? 'Bulk insert operation faulted');
    }

    private function getId(object $entity): string
    {
        return $this->generateEntityIdOnTheClient->tryGetIdFromInstance($entity)
            ?? $this->generateEntityIdOnTheClient->generateDocumentKeyForStorage($entity);
    }

    private static function verifyValidId(?string $id): void
    {
        if (empty($id)) {
            throw new BulkInsertInvalidOperationException("Document id must have a non empty value");
        }

        if (str_ends_with($id, '|')) {
            throw new UnsupportedOperationException("Document ids cannot end with '|', but was called with " . $id);
        }
    }

    private static function assertDocumentId(?string $id): void
    {
        if (empty($id)) {
            throw new IllegalArgumentException("Document id cannot be null or empty");
        }
    }

    private static function validateTimeSeriesName(?string $name): void
    {
        if (empty($name)) {
            throw new IllegalArgumentException("Time series name cannot be null or empty");
        }

        if (StringUtils::startsWithIgnoreCase($name, Headers::INCREMENTAL_TIME_SERIES_PREFIX) && !str_contains($name, '@')) {
            throw new IllegalArgumentException("Time Series name cannot start with " . Headers::INCREMENTAL_TIME_SERIES_PREFIX . " prefix");
        }
    }

    private static function toJson(array $command): string
    {
        return JsonExtensions::getDefaultEntityMapper()->serialize($command, 'json', [
            'empty_array_as_object' => true,
            'json_encode_options' => JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
        ]);
    }
}
