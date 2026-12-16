<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\VoidMaintenanceOperationInterface;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Type\Duration;

class DelayBackupOperation implements VoidMaintenanceOperationInterface
{
    private int $runningBackupTaskId;
    private Duration $duration;

    public function __construct(int $runningBackupTaskId, Duration $duration)
    {
        $this->runningBackupTaskId = $runningBackupTaskId;
        $this->duration = $duration;
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new DelayBackupCommand($this->runningBackupTaskId, $this->duration);
    }
}
