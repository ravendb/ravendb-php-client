<?php

namespace RavenDB\Documents\Operations;

use Closure;
use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\Revisions\AdoptOrphanedRevisionsResult;
use RavenDB\Documents\Operations\Revisions\EnforceConfigurationResult;
use RavenDB\Documents\Operations\Revisions\RevertResult;
use RavenDB\Documents\Operations\Backups\BackupResult;
use RavenDB\Documents\Smuggler\SmugglerResult;
use RavenDB\Exceptions\ExceptionDispatcher;
use RavenDB\Exceptions\ExceptionSchema;
use RavenDB\Exceptions\TimeoutException;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\RequestExecutor;
use RavenDB\Primitives\OperationCancelledException;
use RavenDB\Type\Duration;
use RavenDB\Utils\Stopwatch;
use ArrayObject;
use RavenDB\Documents\Commands\KillOperationCommand;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Primitives\ClosureArray;
use RavenDB\ServerWide\Operations\RestoreResult;

class Operation
{
    private RequestExecutor $requestExecutor;
    private DocumentConventions $conventions;
    private int $id;
    private ?string $nodeTag;
    private ClosureArray $onProgressChanged;

    public function getId(): int
    {
        return $this->id;
    }

    public function __construct(
        RequestExecutor $requestExecutor,
        DocumentConventions $conventions,
        int $id,
        ?string $nodeTag = null
    )
    {
        $this->requestExecutor = $requestExecutor;
        $this->conventions = $conventions;
        $this->id = $id;
        $this->nodeTag = $nodeTag;
        $this->onProgressChanged = new ClosureArray();
    }

    private function fetchOperationState(): OperationState
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $command = $this->getOperationStateCommand($this->conventions, $this->id, $this->nodeTag);
            $this->requestExecutor->execute($command);

            $state = $command->getResult();
            if ($state instanceof ArrayObject) {
                $state = $state->getArrayCopy();
            }
            if (is_array($state)) {
                $state = OperationState::fromArray($state);
            }
            if ($state !== null) {
                return $state;
            }

            usleep(500000);
        }

        throw new IllegalStateException("Could not fetch state of operation '" . $this->id . "' from node '" . $this->nodeTag . "'.");
    }

    protected function getOperationStateCommand(DocumentConventions $conventions, int $id, ?string $nodeTag = null): RavenCommand
    {
        return new GetOperationStateCommand($id, $nodeTag);
    }

    protected function getKillOperationCommand(int $id, ?string $nodeTag = null): RavenCommand
    {
        return new KillOperationCommand($id, $nodeTag);
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function getStatusFetchMode(): OperationStatusFetchMode
    {
        return OperationStatusFetchMode::Polling;
    }

    public function addOnProgressChangedListener(Closure $handler): void
    {
        $this->onProgressChanged->append($handler);
    }

    public function removeOnProgressChangedListener(Closure $handler): void
    {
        $this->onProgressChanged->removeValue($handler);
    }

    public function kill(): void
    {
        $this->requestExecutor->execute($this->getKillOperationCommand($this->id, $this->nodeTag));
    }

    private function notifyProgress(?OperationProgressInterface $progress): void
    {
        if ($progress === null) {
            return;
        }

        foreach ($this->onProgressChanged as $handler) {
            $handler($this, $progress);
        }
    }

    /**
     * Wait for operation completion.
     *
     * It throws TimoutException if $duration is set and operation execution time elapses duration interval.
     *
     * Usage:
     *   - waitForCompletion(): void;               // It will wait until operation is finished
     *   - waitForCompletion(Duration $duration);   // It will wait for given duration
     *   - waitForCompletion(int $seconds);         // It will wait for given seconds
     *
     * @param Duration|int|null $duration
     *
     * @return mixed Returns operation result on Completed status
     */
    public function waitForCompletion(Duration|int|null $duration = null): mixed
    {
        $stopwatch = Stopwatch::createStarted();

        if (is_int($duration)) {
            $duration = Duration::ofSeconds($duration);
        }

        while (true) {
            $state = $this->fetchOperationState();

            switch ($state->getStatus()) {
                case OperationStatus::InProgress:
                    $this->notifyProgress($state->getProgress());
                    break;
                case OperationStatus::Completed:
                    return $this->extractResult($state->getRawResult());
                case OperationStatus::Canceled:
                    throw new OperationCancelledException("Operation '" . $this->id . "' was canceled.");
                case OperationStatus::Faulted:
                    /** @var OperationExceptionResult $exceptionResult */
                    $exceptionResult = JsonExtensions::getDefaultMapper()->denormalize($state->getRawResult(), OperationExceptionResult::class);
                    $schema = new ExceptionSchema();

                    $schema->setUrl($this->requestExecutor->getUrl());
                    $schema->setError($exceptionResult->getError());
                    $schema->setMessage($exceptionResult->getMessage());
                    $schema->setType($exceptionResult->getType());

                    throw ExceptionDispatcher::get($schema, $exceptionResult->getStatusCode() ?? 0);
            }

            if ($duration) {
                if ($stopwatch->elapsedInMillis() > $duration->toMillis()) {
                    throw new TimeoutException("Did not get a reply for operation '" . $this->id . "'.");
                }
            }

            usleep(500000);
        }
    }

    private const RESULT_TYPES = [
        'Raven.Client.Documents.Operations.BulkOperationResult, Raven.Client' => BulkOperationResult::class,
        'Raven.Client.Documents.Operations.Revisions.EnforceConfigurationResult, Raven.Client' => EnforceConfigurationResult::class,
        'Raven.Client.Documents.Operations.Revisions.AdoptOrphanedRevisionsResult, Raven.Client' => AdoptOrphanedRevisionsResult::class,
        'Raven.Client.Documents.Operations.Revisions.RevertResult, Raven.Client' => RevertResult::class,
        'Raven.Client.Documents.Smuggler.SmugglerResult, Raven.Client' => SmugglerResult::class,
        'Raven.Client.Documents.Operations.Backups.BackupResult, Raven.Client' => BackupResult::class,
        'Raven.Client.ServerWide.Operations.RestoreResult, Raven.Client' => RestoreResult::class,
    ];

    protected function extractResult($data): ?object
    {
        $resultClass = array_key_exists('$type', $data) ? (self::RESULT_TYPES[$data['$type']] ?? null) : BulkOperationResult::class;
        if ($resultClass === null) {
            return null;
        }

        return $this->conventions->getEntityMapper()->denormalize($data, $resultClass);
    }

}
