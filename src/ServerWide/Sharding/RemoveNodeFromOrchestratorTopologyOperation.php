<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class RemoveNodeFromOrchestratorTopologyOperation implements ServerOperationInterface
{
    public function __construct(
        private readonly string $databaseName,
        private readonly string $node
    ) {
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new RemoveNodeFromOrchestratorTopologyCommand($this->databaseName, $this->node);
    }
}
