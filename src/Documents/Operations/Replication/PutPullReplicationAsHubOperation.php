<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;

class PutPullReplicationAsHubOperation implements MaintenanceOperationInterface
{
    private PullReplicationDefinition $pullReplicationDefinition;

    public function __construct(PullReplicationDefinition|string|null $nameOrDefinition)
    {
        $definition = is_string($nameOrDefinition) ? new PullReplicationDefinition($nameOrDefinition) : $nameOrDefinition;

        if (empty($definition?->getName())) {
            throw new IllegalArgumentException("Name must have value");
        }

        $this->pullReplicationDefinition = $definition;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new UpdatePullReplicationDefinitionCommand($this->pullReplicationDefinition);
    }
}
