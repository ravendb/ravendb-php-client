<?php

namespace RavenDB\Documents\Session;

use Closure;
use Generator;
use RavenDB\Documents\Commands\StreamResult;
use RavenDB\Documents\Commands\TimeSeriesStreamResult;
use RavenDB\Type\StringArray;
use RavenDB\Documents\Session\Operations\Lazy\EagerSessionOperationsInterface;
use RavenDB\Documents\Session\Operations\Lazy\LazySessionOperationsInterface;
use ReflectionException;
use RavenDB\Documents\Indexes\AbstractCommonApiForIndexes;
use RavenDB\Type\ObjectArray;

interface AdvancedSessionOperationsInterface extends
    AdvancedDocumentSessionOperationsInterface,
    DocumentQueryBuilderInterface
{
    /**
     * Access the eager operations
     * @return EagerSessionOperationsInterface Eager session operations
     */
    function eagerly(): EagerSessionOperationsInterface;

    /**
     * Access the lazy operations
     * @return LazySessionOperationsInterface Lazy session operations
     */
    function lazily(): LazySessionOperationsInterface;

    /**
     * @return AttachmentsSessionOperationsInterface Access the attachments operations
     */
    function attachments(): AttachmentsSessionOperationsInterface;

    /**
     * @return RevisionsSessionOperationsInterface Access the revisions operations
     */
    function revisions(): RevisionsSessionOperationsInterface;

    /**
     * @return ClusterTransactionOperationsInterface Access cluster transaction operations
     */
    function clusterTransaction(): ClusterTransactionOperationsInterface;

    /**
     * Updates entity, or entities in one request, with the latest changes from server
     *
     * @param object|array $entityOrEntities
     */
    public function refresh(object|array $entityOrEntities): void;

    /**
     * Query the specified index using provided raw query
     *
     * @param ?string $className result class
     * @param string $query Query
     *
     * @return RawDocumentQueryInterface Raw document query
     */
    public function rawQuery(?string $className, string $query): RawDocumentQueryInterface;

//    /**
//     * @deprecated  Graph API will be removed in next major version of the product.
//     * Issue a graph query based on the raw match query provided
//     * @param clazz result class
//     * @param query Graph Query
//     * @param <T> result class
//     * @return Graph query
//     */
//    <T> IGraphDocumentQuery<T> graphQuery(Class<T> clazz, String query);


    /**
     * Check if document exists
     * @param ?string $id document id to check
     * @return bool true if document exists
     */
    function exists(?string $id): bool;

    /**
     *
     * @param string $className entity class
     * @param string|null $idPrefix prefix for which documents should be returned e.g. "products/"
     * @param string|null $matches  pipe ('|') separated values for which document IDs (after 'idPrefix') should be matched ('?' any single character, '*' any characters)
     * @param int $start number of documents that should be skipped. By default: 0.
     * @param int $pageSize maximum number of documents that will be retrieved. By default: 25.
     * @param string|null $exclude pipe ('|') separated values for which document IDs (after 'idPrefix') should not be matched ('?' any single character, '*' any characters)
     * @param string|null $startAfter skip document fetching until given ID is found and return documents after that ID (default: null)
     *
     * @return ObjectArray Matched entities
     */
    public function loadStartingWith(
        string $className,
        ?string $idPrefix,
        ?string $matches = null,
        int $start = 0,
        int $pageSize = 25,
        ?string $exclude = null,
        ?string $startAfter = null
    ): ObjectArray;

    /**
     * Loads multiple entities that contain common prefix into a given stream, as {"Results":[...]} JSON.
     *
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
    ): void;

    /**
     * Loads the specified entities with the specified ids directly into a given stream, as {"Results":[...]} JSON.
     *
     * @param resource $output
     */
    public function loadIntoStream(StringArray|array|null $ids, $output): void;

    /**
     * @param string|object|null $idOrEntity
     * @param string|null $path
     * @param mixed $valueToAdd
     */
    function increment($idOrEntity, ?string $path, $valueToAdd): void;

    /**
     * @param string|object|null $idOrEntity
     * @param string|null $path
     * @param mixed $value
     */
    function patch($idOrEntity, ?string $path, $value): void;

    /**
     * @param string|object|null $idOrEntity
     * @param string|null $pathToArray
     * @param Closure $arrayAdder
     */
    public function patchArray($idOrEntity, ?string $pathToArray, Closure $arrayAdder): void;

    /**
     * @param string|object|null $idOrEntity
     * @param string|null $pathToObject
     * @param Closure $dictionaryAdder
     */
    public function patchObject($idOrEntity, ?string $pathToObject, Closure $dictionaryAdder): void;

    /**
     * @param string|null $id
     * @param object      $entity
     * @param string|null $pathToObject
     * @param mixed       $value
     */
    public function addOrPatch(?string $id, object $entity, ?string $pathToObject, $value): void;

    public function addOrPatchArray(?string $id, object $entity, ?string $pathToArray, Closure $arrayAdder): void;

    /**
     * @param string|null $id
     * @param object      $entity
     * @param string|null $pathToObject
     * @param mixed       $valToAdd
     */
    public function addOrIncrement(?string $id, object $entity, ?string $pathToObject, $valToAdd): void;


    /**
     * Streams the results of the query, converting them to entities along the way.
     * The request is sent and the statistics are filled before this method returns.
     * Results of time series queries come as TimeSeriesStreamResult, any other as StreamResult.
     * Streamed entities are not tracked by the session.
     *
     * @return Generator<StreamResult|TimeSeriesStreamResult>
     */
    public function stream(
        DocumentQueryInterface|RawDocumentQueryInterface $query,
        ?StreamQueryStatistics &$streamQueryStats = null
    ): Generator;

    /**
     * Streams the documents whose ids start with the given prefix, converting them to entities along the way.
     *
     * @return Generator<StreamResult>
     */
    public function streamStartingWith(
        string $className,
        ?string $startsWith,
        ?string $matches = null,
        int $start = 0,
        int $pageSize = PHP_INT_MAX,
        ?string $startAfter = null
    ): Generator;

    /**
     * Writes the raw results of the query directly into the given stream.
     *
     * @param resource $output
     */
    public function streamInto(DocumentQueryInterface|RawDocumentQueryInterface $query, $output): void;

    /**
     * Loads the specified entity with the specified id and changeVector.
     *
     * If the entity is loaded into the session, the tracked entity will be returned otherwise the entity will be loaded only if it is fresher then the provided changeVector.
     *
     * @template T
     *
     * @param ?string $className Result class
     * @param ?string $id Identifier of a entity that will be conditional loaded.
     * @param ?string $changeVector Change vector of an entity that will be conditional loaded.
     *
     * @return ConditionalLoadResult<T> Entity and change vector
     */
    function conditionalLoad(?string $className, ?string $id, ?string $changeVector): ConditionalLoadResult;
}
