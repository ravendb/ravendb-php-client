<?php

namespace RavenDB\Documents;

use Closure;
use RavenDB\Auth\AuthOptions;
use RavenDB\Documents\BulkInsert\BulkInsertOperation;
use RavenDB\Documents\BulkInsert\BulkInsertOptions;
use RavenDB\Documents\Changes\DatabaseChangesInterface;
use RavenDB\Documents\Changes\SingleNodeDatabaseChangesInterface;
use RavenDB\Documents\Identity\HiLoIdGeneratorInterface;
use RavenDB\Documents\Operations\OperationExecutor;
use RavenDB\Documents\Indexes\AbstractIndexCreationTaskArray;
use RavenDB\Documents\Indexes\AbstractIndexCreationTaskInterface;
use RavenDB\Documents\Operations\MaintenanceOperationExecutor;
use RavenDB\Documents\Subscriptions\DocumentSubscriptions;
use RavenDB\Documents\Session\AfterConversionToEntityEventArgs;
use RavenDB\Documents\Session\BeforeConversionToEntityEventArgs;
use RavenDB\Documents\Session\DocumentSessionInterface;
use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Smuggler\DatabaseSmuggler;
use RavenDB\Documents\AI\AiOperations;
use RavenDB\Documents\TimeSeries\TimeSeriesOperations;
use RavenDB\Primitives\CleanCloseable;
use RavenDB\Type\Duration;
use RavenDB\Type\UrlArray;
use RavenDB\Http\RequestExecutor;
use RavenDB\Documents\Conventions\DocumentConventions;

interface DocumentStoreInterface
{
    public function getAuthOptions(): ?AuthOptions;
//  KeyStore getCertificate();

    function getHiLoIdGenerator(): ?HiLoIdGeneratorInterface;

    function addBeforeStoreListener(Closure $handler);
    function removeBeforeStoreListener(Closure $handler);

    /** AfterSaveChangesEventArgs */
    function addAfterSaveChangesListener(Closure $handler): void;
    /** AfterSaveChangesEventArgs */
    function removeAfterSaveChangesListener(Closure $handler): void;

    function addBeforeDeleteListener(Closure $handler);
    function removeBeforeDeleteListener(Closure $handler);

    function addBeforeQueryListener(Closure $handler);
    function removeBeforeQueryListener(Closure $handler);

    function addBeforeConversionToDocumentListener(Closure $handler): void;
    function removeBeforeConversionToDocumentListener(Closure $handler): void;

    function addAfterConversionToDocumentListener(Closure $handler): void;
    function removeAfterConversionToDocumentListener(Closure $handler): void;

    /**
     * @param Closure $handler with args: BeforeConversionToEntityEventArgs
     */
    function addBeforeConversionToEntityListener(Closure $handler): void;

    /**
     * @param Closure $handler with args: BeforeConversionToEntityEventArgs
     */
    function removeBeforeConversionToEntityListener(Closure $handler): void;

    /**
     * @param Closure $handler with args: AfterConversionToEntityEventArgs
     */
    function addAfterConversionToEntityListener(Closure $handler): void;

    /**
     * @param Closure $handler with args: AfterConversionToEntityEventArgs
     */
    function removeAfterConversionToEntityListener(Closure $handler): void;

//    void addOnBeforeRequestListener(EventHandler<BeforeRequestEventArgs> handler);
//    void removeOnBeforeRequestListener(EventHandler<BeforeRequestEventArgs> handler);

//    void addOnSucceedRequestListener(EventHandler<SucceedRequestEventArgs> handler);
//    void removeOnSucceedRequestListener(EventHandler<SucceedRequestEventArgs> handler);

    /**
     * @param Closure $handler with args: FailedRequestEventArgs
     */
    function addOnFailedRequestListener(Closure $handler): void;

    /**
     * @param Closure $handler with args: FailedRequestEventArgs
     */
    function removeOnFailedRequestListener(Closure $handler): void;

    /**
     * @param Closure $handler with args: TopologyUpdatedEventArgs
     */
    function addOnTopologyUpdatedListener(Closure $handler): void;
    function removeOnTopologyUpdatedListener(Closure $handler): void;

    /**
     * @param Closure $handler with args: SessionCreatedEventArgs
     */
    function addOnSessionCreatedListener(Closure $handler): void;
    function removeOnSessionCreatedListener(Closure $handler): void;
//
//    void addOnSessionClosingListener(EventHandler<SessionClosingEventArgs> handler);
//    void removeOnSessionClosingListener(EventHandler<SessionClosingEventArgs> handler);

//    /**
//     * @return Gets the identifier for this store.
//     */
//    String getIdentifier();
//
//    /**
//     * Sets the identifier for this store.
//     * @param identifier Identifier to set
//     */
//    void setIdentifier(String identifier);

    /**
     * Initializes this instance.
     *
     * @return DocumentStoreInterface initialized store
     */
    public function initialize(): DocumentStoreInterface;

    /**
     * Opens the session for a particular database
     *
     * @param null|string|SessionOptions $dbNameOrOptions Database to use
     *
     * @return DocumentSessionInterface Document session
     */
    public function openSession(null|string|SessionOptions $dbNameOrOptions = null): DocumentSessionInterface;

    /**
     * Executes the index creation
     * @param AbstractIndexCreationTaskInterface $task Index Creation task to use
     * @param string|null $database Target database
     */
    function executeIndex(AbstractIndexCreationTaskInterface $task, ?string $database = null): void;

    /**
     * Executes the index creation
     * @param array|AbstractIndexCreationTaskArray $tasks Index Creation tasks to use
     * @param ?string $database Target database
     */
    function executeIndexes(AbstractIndexCreationTaskArray|array $tasks, ?string $database = null): void;

    function timeSeries(): TimeSeriesOperations;

    public function ai(): AiOperations;

    /**
     * Gets the conventions
     * @return DocumentConventions Document conventions
     */
    public function & getConventions(): DocumentConventions;

    /**
     * Gets the URL's
     *
     * @return UrlArray|null Store urls
     */
    public function getUrls(): ?UrlArray;

    public function bulkInsert(?string $database = null, ?BulkInsertOptions $options = null): BulkInsertOperation;

    public function subscriptions(): DocumentSubscriptions;

    public function getDatabase(): ?string;

    public function getRequestExecutor(?string $database = null): RequestExecutor;

    public function maintenance(): MaintenanceOperationExecutor;

    /**
     * @return ($nodeTag is null ? DatabaseChangesInterface : SingleNodeDatabaseChangesInterface)
     */
    public function changes(?string $database = null, ?string $nodeTag = null): DatabaseChangesInterface;

    public function operations(): OperationExecutor;

    public function smuggler(): DatabaseSmuggler;

    public function setRequestTimeout(?Duration $timeout, ?string $database = null): CleanCloseable;

    public function close(): void;
}
