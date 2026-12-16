<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class UpdateExternalReplicationOperation implements MaintenanceOperationInterface
{
    private ?ExternalReplication $newWatcher;

    public function __construct(?ExternalReplication $newWatcher)
    {
        $this->newWatcher = $newWatcher;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new UpdateExternalReplicationCommand($this->newWatcher);
    }
}
