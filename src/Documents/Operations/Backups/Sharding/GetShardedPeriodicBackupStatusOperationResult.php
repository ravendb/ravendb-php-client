<?php

namespace RavenDB\Documents\Operations\Backups\Sharding;

use RavenDB\Documents\Operations\Backups\AbstractGetPeriodicBackupStatusOperationResult;
use RavenDB\Documents\Operations\Backups\PeriodicBackupStatus;

class GetShardedPeriodicBackupStatusOperationResult extends AbstractGetPeriodicBackupStatusOperationResult
{
    /** @var array<int, PeriodicBackupStatus> */
    private array $statuses = [];

    /**
     * @return array<int, PeriodicBackupStatus> statuses by shard number
     */
    public function getStatuses(): array
    {
        return $this->statuses;
    }

    /**
     * @param array<int, PeriodicBackupStatus> $statuses
     */
    public function setStatuses(array $statuses): void
    {
        $this->statuses = $statuses;
    }
}
