<?php

namespace RavenDB\Documents\Session;

use Generator;
use RavenDB\Constants\DocumentsMetadata;
use RavenDB\Constants\TimeSeries;
use RavenDB\Documents\Commands\StreamResult;
use RavenDB\Documents\Commands\TimeSeriesStreamResult;
use RavenDB\Documents\Queries\TimeSeries\TimeSeriesQueryResult;
use RavenDB\Documents\Session\Operations\LoadOperation;
use RavenDB\Documents\Session\Operations\LoadStartingWithOperation;
use RavenDB\Documents\Session\Operations\QueryOperation;
use RavenDB\Documents\Session\Operations\StreamOperation;
use RavenDB\Documents\Session\Tokens\FieldsToFetchToken;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Json\MetadataAsDictionary;
use RavenDB\Type\StringArray;

trait DocumentSessionStreamTrait
{
    /**
     * Streams the query results. The request is sent and the statistics are filled before this method returns.
     *
     * @return Generator<StreamResult|TimeSeriesStreamResult>
     */
    public function stream(
        DocumentQueryInterface|RawDocumentQueryInterface $query,
        ?StreamQueryStatistics &$streamQueryStats = null
    ): Generator {
        /** @var AbstractDocumentQuery $query */
        $stats = new StreamQueryStatistics();
        $streamOperation = new StreamOperation($this, $stats);
        $command = $streamOperation->createRequest($query->initializeQueryOperation()->getIndexQuery());

        $this->requestExecutor->execute($command, $this->sessionInfo);
        $streamOperation->ensureIsAcceptable($query->getIndexName(), $command->getResult());

        $result = $streamOperation->setResult($command->getResult());
        $streamQueryStats = $stats;

        return $this->yieldStreamResults($query, $result);
    }

    /**
     * @return Generator<StreamResult>
     */
    public function streamStartingWith(
        string $className,
        ?string $startsWith,
        ?string $matches = null,
        int $start = 0,
        int $pageSize = PHP_INT_MAX,
        ?string $startAfter = null
    ): Generator {
        $streamOperation = new StreamOperation($this);
        $command = $streamOperation->createRequestForStartsWith($startsWith, $matches, $start, $pageSize, null, $startAfter);

        $this->requestExecutor->execute($command, $this->sessionInfo);

        $enumerator = $streamOperation->setResult($command->getResult());

        return (function () use ($className, $enumerator) {
            foreach ($enumerator as $json) {
                yield $this->createStreamResult($className, $json, null, false);
            }
        })();
    }

    /**
     * @param resource $output
     */
    public function streamInto(DocumentQueryInterface|RawDocumentQueryInterface $query, $output): void
    {
        self::assertOutputIsResource($output);

        /** @var AbstractDocumentQuery $query */
        $streamOperation = new StreamOperation($this);
        $command = $streamOperation->createRequest($query->initializeQueryOperation()->getIndexQuery(), false);

        $this->requestExecutor->execute($command, $this->sessionInfo);
        $streamOperation->ensureIsAcceptable($query->getIndexName(), $command->getResult());

        try {
            stream_copy_to_stream($command->getResult()->getStream(), $output);
        } finally {
            $command->getResult()->getResponse()->close();
        }
    }

    /**
     * @param resource $output
     */
    public function loadIntoStream(StringArray|array|null $ids, $output): void
    {
        if ($ids === null) {
            throw new IllegalArgumentException('Ids cannot be null');
        }
        self::assertOutputIsResource($output);

        $operation = new LoadOperation($this);
        $operation->byIds($ids);

        $command = $operation->createRequest();
        if ($command !== null) {
            $this->requestExecutor->execute($command, $this->sessionInfo);
            self::writeDocumentsResult($command->getResult(), $output);
        }
    }

    /**
     * @param resource $output
     */
    public function loadStartingWithIntoStream(
        ?string $idPrefix,
        $output,
        ?string $matches = null,
        int $start = 0,
        int $pageSize = 25,
        ?string $exclude = null,
        ?string $startAfter = null
    ): void {
        if ($idPrefix === null) {
            throw new IllegalArgumentException('idPrefix cannot be null');
        }
        self::assertOutputIsResource($output);

        $operation = new LoadStartingWithOperation($this);
        $this->loadStartingWithInternal($idPrefix, $operation, $output, $matches, $start, $pageSize, $exclude, $startAfter);
    }

    private function yieldStreamResults(AbstractDocumentQuery $query, Generator $enumerator): Generator
    {
        $className = $query->getQueryClass();
        $fieldsToFetch = $query->getFieldsToFetchToken();
        $isProjectInto = $query->isProjectInto();
        $isTimeSeries = $className !== null && is_a($className, TimeSeriesQueryResult::class, true);

        foreach ($enumerator as $json) {
            $query->invokeAfterStreamExecuted($json);
            yield $isTimeSeries
                ? $this->createTimeSeriesStreamResult($className, $json)
                : $this->createStreamResult($className, $json, $fieldsToFetch, $isProjectInto);
        }
    }

    private function createStreamResult(?string $className, array $json, ?FieldsToFetchToken $fieldsToFetch, bool $isProjectInto): StreamResult
    {
        $result = new StreamResult();
        $id = $this->fillStreamResult($result, $json);
        $result->setDocument(QueryOperation::deserialize(
            $className,
            $id,
            $json,
            $json[DocumentsMetadata::KEY] ?? [],
            $fieldsToFetch,
            true,
            $this,
            $isProjectInto
        ));
        return $result;
    }

    private function createTimeSeriesStreamResult(string $className, array $json): TimeSeriesStreamResult
    {
        $result = new TimeSeriesStreamResult();
        $this->fillStreamResult($result, $json);

        $entries = [];
        foreach ($json as $key => $value) {
            if (str_starts_with($key, TimeSeries::QUERY_FUNCTION)) {
                $entries = $value;
                break;
            }
        }

        $result->setResult($this->getConventions()->getEntityMapper()->denormalize(
            ['Count' => count($entries), 'Results' => $entries],
            $className
        ));
        return $result;
    }

    private function fillStreamResult(StreamResult|TimeSeriesStreamResult $result, array $json): ?string
    {
        $metadata = $json[DocumentsMetadata::KEY] ?? [];

        // map-reduce results have neither @id nor @change-vector
        $id = $metadata[DocumentsMetadata::ID] ?? null;
        $result->setId($id);
        $result->setChangeVector($id !== null ? ($metadata[DocumentsMetadata::CHANGE_VECTOR] ?? null) : null);
        $result->setMetadata(new MetadataAsDictionary($metadata));

        return $id;
    }

    private static function writeDocumentsResult($result, $output): void
    {
        fwrite($output, JsonExtensions::getDefaultMapper()->serialize($result, 'json'));
    }

    private static function assertOutputIsResource($output): void
    {
        if (!is_resource($output)) {
            throw new IllegalArgumentException('Output cannot be null');
        }
    }
}
