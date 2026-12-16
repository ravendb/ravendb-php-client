<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\VoidMaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;

class RegisterReplicationHubAccessOperation implements VoidMaintenanceOperationInterface
{
    private string $hubName;
    private ReplicationHubAccess $access;

    public function __construct(?string $hubName, ?ReplicationHubAccess $access)
    {
        if ($hubName === null || trim($hubName) === '') {
            throw new IllegalArgumentException("Value cannot be null or whitespace: hubName");
        }

        if ($access === null) {
            throw new IllegalArgumentException("Access cannot be null");
        }

        $this->hubName = $hubName;
        $this->access = $access;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new RegisterReplicationHubAccessCommand($this->hubName, $this->access);
    }
}
