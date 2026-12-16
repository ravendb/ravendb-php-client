<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class StartBackupOperation implements MaintenanceOperationInterface
{
    private bool $isFullBackup;
    private int $taskId;

    public function __construct(bool $isFullBackup, int $taskId)
    {
        $this->isFullBackup = $isFullBackup;
        $this->taskId = $taskId;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new StartBackupCommand($this->isFullBackup, $this->taskId);
    }
}
