<?php

namespace RavenDB\Documents\Operations;

use InvalidArgumentException;
use RavenDB\Documents\DocumentStore;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\RequestExecutor;
use RavenDB\Http\ResultInterface;
use RavenDB\ServerWide\Operations\ServerOperationExecutor;
use RavenDB\Utils\ClientShardHelper;
use RavenDB\Utils\StringUtils;

class MaintenanceOperationExecutor
{
    private DocumentStore $store;
    private ?string $databaseName;
    private ?string $nodeTag;
    private ?RequestExecutor $requestExecutor = null;
    private ?ServerOperationExecutor $serverOperationExecutor = null;

    public function __construct(DocumentStore $store, ?string $databaseName = null, ?string $nodeTag = null)
    {
        $this->store = $store;
        $this->databaseName = $databaseName ?? $store->getDatabase();
        $this->nodeTag = $nodeTag;
    }

    /**
     * @throws InvalidArgumentException
     * @throws IllegalStateException
     */
    private function getRequestExecutor(): RequestExecutor
    {
        if ($this->requestExecutor == null) {
            return $this->requestExecutor =
                ($this->databaseName != null) ? $this->store->getRequestExecutor($this->databaseName) : null;
        }

        return $this->requestExecutor;
    }

    /**
     * @throws InvalidArgumentException
     */
    public function server(): ServerOperationExecutor
    {
        if ($this->serverOperationExecutor == null) {
            $this->serverOperationExecutor = ServerOperationExecutor::forStore($this->store);
        }

        return $this->serverOperationExecutor;
    }

    public function forDatabase(?string $databaseName): MaintenanceOperationExecutor
    {
        if (StringUtils::equalsIgnoreCase($this->databaseName, $databaseName)) {
            return $this;
        }

        return new MaintenanceOperationExecutor($this->store, $databaseName, $this->nodeTag);
    }

    public function forNode(?string $nodeTag): MaintenanceOperationExecutor
    {
        if (StringUtils::equalsIgnoreCase($this->nodeTag, $nodeTag)) {
            return $this;
        }

        return new MaintenanceOperationExecutor($this->store, $this->databaseName, $nodeTag);
    }

    public function forShard(int $shardNumber): MaintenanceOperationExecutor
    {
        $databaseName = ClientShardHelper::toDatabaseName($this->databaseName);
        $newDatabaseName = ClientShardHelper::toShardName($databaseName, $shardNumber);
        if (StringUtils::equalsIgnoreCase($this->databaseName, $newDatabaseName)) {
            return $this;
        }

        return new MaintenanceOperationExecutor($this->store, $newDatabaseName, $this->nodeTag);
    }

    /**
     * @param MaintenanceOperationInterface $operation
     *
     * @return ResultInterface|mixed|null
     */
    public function send(MaintenanceOperationInterface $operation)
    {
        $command = $this->executeCommand($operation);
        return $command->getResult();
    }

    public function sendAsync(MaintenanceOperationInterface $operation): Operation
    {
        $command = $this->executeCommand($operation);

        /** @var OperationIdResult $operationIdResult */
        $operationIdResult = $command->getResult();
        $node = $command->getSelectedNodeTag() ?? $operationIdResult->getOperationNodeTag();

        if ($operationIdResult->getResult() !== null) {
            return new OperationWithResult(
                $this->getRequestExecutor(),
                $this->getRequestExecutor()->getConventions(),
                $operationIdResult->getResult(),
                $operationIdResult->getOperationId(),
                $node
            );
        }

        return new Operation(
            $this->getRequestExecutor(),
            $this->getRequestExecutor()->getConventions(),
            $operationIdResult->getOperationId(),
            $node
        );
    }

    private function executeCommand(MaintenanceOperationInterface $operation): RavenCommand
    {
        $this->assertDatabaseNameSet();
        $command = $operation->getCommand($this->getRequestExecutor()->getConventions());
        if ($this->nodeTag !== null) {
            $command->setSelectedNodeTag($this->nodeTag);
        }

        $this->getRequestExecutor()->execute($command);

        return $command;
    }

    private function assertDatabaseNameSet(): void
    {
        if ($this->databaseName == null) {
            throw new IllegalStateException(
              "Cannot use maintenance without a database defined, did you forget to call forDatabase?"
            );
        }
    }
}
