<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\ServerWide\Operations\ServerOperationInterface;

class PutServerWideExternalReplicationOperation implements ServerOperationInterface
{
    private ServerWideExternalReplication $configuration;

    public function __construct(?ServerWideExternalReplication $configuration)
    {
        if ($configuration === null) {
            throw new IllegalArgumentException("Configuration cannot be null");
        }

        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new PutServerWideExternalReplicationCommand($this->configuration);
    }
}
