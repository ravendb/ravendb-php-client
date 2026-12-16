<?php

namespace RavenDB\Documents\Subscriptions;

use RavenDB\Documents\Commands\CreateSubscriptionCommand;
use RavenDB\Documents\Commands\DeleteSubscriptionCommand;
use RavenDB\Documents\Commands\DropSubscriptionConnectionCommand;
use RavenDB\Documents\Commands\GetSubscriptionsCommand;
use RavenDB\Documents\Commands\GetSubscriptionStateCommand;
use RavenDB\Documents\Commands\UpdateSubscriptionCommand;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\DocumentStoreBase;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Documents\Operations\OngoingTasks\ToggleOngoingTaskStateOperation;
use RavenDB\Documents\Session\IncludesUtil;
use RavenDB\Documents\Session\Loaders\SubscriptionIncludeBuilder;
use RavenDB\Documents\Session\Tokens\CounterIncludesToken;
use RavenDB\Documents\Session\Tokens\QueryToken;
use RavenDB\Documents\Session\Tokens\TimeSeriesIncludesToken;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Extensions\StringExtensions;
use RavenDB\Utils\StringBuilder;
use RavenDB\Utils\StringUtils;

class DocumentSubscriptions
{
    public const INCLUDE_REVISIONS_RQL = "(Revisions = true)";

    private DocumentStoreInterface $store;

    /** @var array<int, SubscriptionWorker> */
    private array $workers = [];

    public function __construct(DocumentStoreInterface $store)
    {
        $this->store = $store;
    }

    /**
     * Creates a data subscription in a database. The subscription will expose all documents that match the specified
     * subscription options. Pass a class name to subscribe to its collection, optionally with options.
     *
     * create(SubscriptionCreationOptions $options, ?string $database = null)
     * create(string $className, ?string $database = null)
     * create(string $className, SubscriptionCreationOptions|PredicateSubscriptionCreationOptions|null $options, ?string $database = null)
     */
    public function create(
        string|SubscriptionCreationOptions                                      $classNameOrOptions,
        null|string|SubscriptionCreationOptions|PredicateSubscriptionCreationOptions $optionsOrDatabase = null,
        ?string                                                                 $database = null
    ): string
    {
        if ($classNameOrOptions instanceof SubscriptionCreationOptions) {
            if ($optionsOrDatabase !== null && !is_string($optionsOrDatabase)) {
                throw new IllegalArgumentException("Second argument must be the database name when options are passed first");
            }
            $options = $classNameOrOptions->getIncludes() !== null
                ? self::createSubscriptionOptionsFromClass($this->store->getConventions(), $classNameOrOptions, null, false)
                : $classNameOrOptions;
            return $this->createFromOptions($options, $optionsOrDatabase);
        }

        if (is_string($optionsOrDatabase)) {
            $database = $optionsOrDatabase;
            $optionsOrDatabase = null;
        }

        if ($optionsOrDatabase instanceof PredicateSubscriptionCreationOptions) {
            $optionsOrDatabase = $optionsOrDatabase->toSubscriptionCreationOptions();
        }

        $options = self::createSubscriptionOptionsFromClass($this->store->getConventions(), $optionsOrDatabase, $classNameOrOptions, false);
        return $this->createFromOptions($options, $database);
    }

    /**
     * Creates a data subscription over the revisions of the given class collection.
     */
    public function createForRevisions(string $className, ?SubscriptionCreationOptions $options = null, ?string $database = null): string
    {
        $options = self::createSubscriptionOptionsFromClass($this->store->getConventions(), $options, $className, true);
        return $this->createFromOptions($options, $database);
    }

    private function createFromOptions(?SubscriptionCreationOptions $options, ?string $database): string
    {
        if ($options == null) {
            throw new IllegalStateException("Cannot create a subscription if options is null");
        }

        if ($options->getQuery() === null) {
            throw new IllegalStateException("Cannot create a subscription if the script is null");
        }

        $requestExecutor = $this->store->getRequestExecutor(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database));

        $command = new CreateSubscriptionCommand($options);
        $requestExecutor->execute($command);

        return $command->getResult()->getName();
    }

    public static function createSubscriptionOptionsFromClass(
        DocumentConventions          $conventions,
        ?SubscriptionCreationOptions $criteria,
        ?string                      $className,
        bool                         $revisions
    ): SubscriptionCreationOptions
    {
        $criteria ??= new SubscriptionCreationOptions();

        if ($criteria->getQuery() !== null) {
            $queryBuilder = new StringBuilder($criteria->getQuery());
        } else {
            if ($className === null) {
                throw new IllegalStateException("Cannot create a subscription if the script is null");
            }

            $queryBuilder = new StringBuilder("from '");
            StringExtensions::escapeString($queryBuilder, $conventions->getCollectionNameForClass($className));
            $queryBuilder->append("'");

            if ($revisions) {
                $queryBuilder->append(" ")->append(self::INCLUDE_REVISIONS_RQL);
            }

            $queryBuilder->append(" as doc");
        }

        $includes = $criteria->getIncludes();
        if ($includes !== null) {
            $builder = new SubscriptionIncludeBuilder($conventions);
            $includes($builder);

            self::appendIncludes($queryBuilder, $builder);
        }

        $criteria->setQuery($queryBuilder->__toString());
        return $criteria;
    }

    private static function appendIncludes(StringBuilder $queryBuilder, SubscriptionIncludeBuilder $builder): void
    {
        $numberOfIncludesAdded = 0;

        $startIncludesIfNeeded = function () use ($queryBuilder, &$numberOfIncludesAdded) {
            if ($numberOfIncludesAdded == 0) {
                $queryBuilder->append(PHP_EOL)->append("include ");
            } else {
                $queryBuilder->append(",");
            }
            $numberOfIncludesAdded++;
        };

        if ($builder->documentsToInclude !== null) {
            foreach ($builder->documentsToInclude as $inc) {
                $startIncludesIfNeeded();

                $include = "doc." . $inc;
                $escapedInclude = null;
                if (IncludesUtil::requiresQuotes($include, $escapedInclude)) {
                    $queryBuilder->append("'")->append($escapedInclude)->append("'");
                } else {
                    $queryBuilder->append(QueryToken::isKeyword($include) ? "'" . $include . "'" : $include);
                }
            }
        }

        if ($builder->isAllCounters()) {
            $startIncludesIfNeeded();
            CounterIncludesToken::all("")->writeTo($queryBuilder);
        } elseif ($builder->getCountersToInclude() !== null) {
            foreach ($builder->getCountersToInclude() as $counterName) {
                $startIncludesIfNeeded();
                CounterIncludesToken::create("", $counterName)->writeTo($queryBuilder);
            }
        }

        if ($builder->getTimeSeriesToInclude() !== null) {
            foreach ($builder->getTimeSeriesToInclude() as $timeSeriesRange) {
                $startIncludesIfNeeded();
                TimeSeriesIncludesToken::create("", $timeSeriesRange)->writeTo($queryBuilder);
            }
        }
    }

    /**
     * @return SubscriptionState[]
     */
    public function getSubscriptions(int $start, int $take, ?string $database = null): array
    {
        $requestExecutor = $this->store->getRequestExecutor(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database));

        $command = new GetSubscriptionsCommand($start, $take);
        $requestExecutor->execute($command);

        return $command->getResult() ?? [];
    }

    public function delete(string $name, ?string $database = null): void
    {
        $requestExecutor = $this->store->getRequestExecutor(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database));

        $requestExecutor->execute(new DeleteSubscriptionCommand($name));
    }

    public function getSubscriptionState(?string $subscriptionName, ?string $database = null): SubscriptionState
    {
        if (StringUtils::isEmpty($subscriptionName)) {
            throw new IllegalArgumentException("SubscriptionName cannot be null");
        }

        $requestExecutor = $this->store->getRequestExecutor(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database));

        $command = new GetSubscriptionStateCommand($subscriptionName);
        $requestExecutor->execute($command);

        return $command->getResult();
    }

    /**
     * Force server to close all current client subscription connections to the server
     */
    public function dropConnection(string $name, ?string $database = null): void
    {
        $requestExecutor = $this->store->getRequestExecutor(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database));

        $requestExecutor->execute(new DropSubscriptionConnectionCommand($name));
    }

    public function enable(string $name, ?string $database = null): void
    {
        $this->store->maintenance()->forDatabase(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database))
            ->send(new ToggleOngoingTaskStateOperation($name, OngoingTaskType::subscription(), false));
    }

    public function disable(string $name, ?string $database = null): void
    {
        $this->store->maintenance()->forDatabase(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database))
            ->send(new ToggleOngoingTaskStateOperation($name, OngoingTaskType::subscription(), true));
    }

    public function update(?SubscriptionUpdateOptions $options, ?string $database = null): string
    {
        if ($options == null) {
            throw new IllegalArgumentException("Cannot update a subscription if options is null");
        }

        if (StringUtils::isEmpty($options->getName()) && $options->getId() === null) {
            throw new IllegalArgumentException("Cannot update a subscription if both options.name and options.id are null");
        }

        $requestExecutor = $this->store->getRequestExecutor(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database));

        $command = new UpdateSubscriptionCommand($options);
        $requestExecutor->execute($command);

        return $command->getResult()->getName();
    }

    /**
     * Opens a worker that pulls documents of a subscription over TCP. Start it with run(), which blocks until the worker stops.
     *
     * @param string|null $className class the documents are converted to, null to receive raw arrays
     */
    public function getSubscriptionWorker(
        string|SubscriptionWorkerOptions $optionsOrSubscriptionName,
        ?string                          $className = null,
        ?string                          $database = null
    ): SubscriptionWorker
    {
        return $this->createWorker($optionsOrSubscriptionName, $className, false, $database);
    }

    /**
     * Opens a worker for a revisions subscription. Each item's result is a Revision holding the previous and current document.
     */
    public function getSubscriptionWorkerForRevisions(
        string|SubscriptionWorkerOptions $optionsOrSubscriptionName,
        string                           $className,
        ?string                          $database = null
    ): SubscriptionWorker
    {
        return $this->createWorker($optionsOrSubscriptionName, $className, true, $database);
    }

    private function createWorker(
        string|SubscriptionWorkerOptions $optionsOrSubscriptionName,
        ?string                          $className,
        bool                             $revisions,
        ?string                          $database
    ): SubscriptionWorker
    {
        if (!$this->store instanceof DocumentStoreBase) {
            throw new IllegalStateException("Subscription workers require a DocumentStoreBase");
        }
        $this->store->assertInitialized();

        $options = is_string($optionsOrSubscriptionName)
            ? new SubscriptionWorkerOptions($optionsOrSubscriptionName)
            : $optionsOrSubscriptionName;

        $worker = new SubscriptionWorker($options, $className, $revisions, $this->store, $database);
        $worker->addOnClosed(function (SubscriptionWorker $closed) {
            unset($this->workers[spl_object_id($closed)]);
        });
        $this->workers[spl_object_id($worker)] = $worker;

        return $worker;
    }

    /**
     * Forces the server to close the connection of the given worker.
     */
    public function dropSubscriptionWorker(SubscriptionWorker $worker, ?string $database = null): void
    {
        $requestExecutor = $this->store->getRequestExecutor(DocumentStoreBase::getEffectiveDatabaseForStore($this->store, $database));

        $requestExecutor->execute(new DropSubscriptionConnectionCommand($worker->getSubscriptionName(), $worker->getWorkerId()));
    }

    public function close(): void
    {
        foreach ($this->workers as $worker) {
            $worker->close();
        }
    }
}
