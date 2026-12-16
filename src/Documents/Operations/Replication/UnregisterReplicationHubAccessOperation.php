<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\VoidMaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;

class UnregisterReplicationHubAccessOperation implements VoidMaintenanceOperationInterface
{
    private string $hubName;
    private string $thumbprint;

    public function __construct(?string $hubName, ?string $thumbprint)
    {
        if ($hubName === null || trim($hubName) === '') {
            throw new IllegalArgumentException("Value cannot be null or whitespace: hubName");
        }

        if ($thumbprint === null || trim($thumbprint) === '') {
            throw new IllegalArgumentException("Value cannot be null or whitespace: thumbprint");
        }

        $this->hubName = $hubName;
        $this->thumbprint = $thumbprint;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new UnregisterReplicationHubAccessCommand($this->hubName, $this->thumbprint);
    }
}
