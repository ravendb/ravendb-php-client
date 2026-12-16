<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class UpdatePeriodicBackupOperation implements MaintenanceOperationInterface
{
    private ?PeriodicBackupConfiguration $configuration;

    public function __construct(?PeriodicBackupConfiguration $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new UpdatePeriodicBackupCommand($this->configuration);
    }
}
