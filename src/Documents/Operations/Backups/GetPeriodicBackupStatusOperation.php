<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class GetPeriodicBackupStatusOperation implements MaintenanceOperationInterface
{
    private int $taskId;

    public function __construct(int $taskId)
    {
        $this->taskId = $taskId;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetPeriodicBackupStatusCommand($this->taskId);
    }
}
