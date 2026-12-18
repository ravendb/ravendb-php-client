<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class AddDatabaseShardOperation implements ServerOperationInterface
{
    public function __construct(
        private readonly string $databaseName,
        private readonly ?int $shardNumber = null,
        private readonly ?bool $dynamicNodeDistribution = null,
        private readonly ?array $nodes = null,
        private readonly ?int $replicationFactor = null
    ) {
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new AddDatabaseShardCommand($this->databaseName, $this->shardNumber, $this->nodes, $this->replicationFactor, $this->dynamicNodeDistribution);
    }
}
