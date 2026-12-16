<?php

namespace RavenDB\Documents\Operations\Backups\Sharding;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class GetShardedPeriodicBackupStatusOperation implements MaintenanceOperationInterface
{
    private int $taskId;

    public function __construct(int $taskId)
    {
        $this->taskId = $taskId;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetShardedPeriodicBackupStatusCommand($this->taskId);
    }
}
