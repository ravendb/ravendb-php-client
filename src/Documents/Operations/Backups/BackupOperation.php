<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Http\RavenCommand;

class BackupOperation implements MaintenanceOperationInterface
{
    private BackupConfiguration $backupConfiguration;

    public function __construct(?BackupConfiguration $backupConfiguration)
    {
        if ($backupConfiguration === null) {
            throw new IllegalArgumentException("BackupConfiguration cannot be null");
        }

        if (!$backupConfiguration->hasBackup()) {
            throw new IllegalStateException("Cannot start the one-time backup using the provided configuration since the backup configuration defines no destinations.");
        }

        $this->backupConfiguration = $backupConfiguration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new BackupCommand($this->backupConfiguration);
    }
}
