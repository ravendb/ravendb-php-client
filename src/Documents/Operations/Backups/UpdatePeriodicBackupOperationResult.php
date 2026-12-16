<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class UpdatePeriodicBackupOperationResult
{
    #[SerializedName("RaftCommandIndex")]
    private int $raftCommandIndex = 0;

    #[SerializedName("TaskId")]
    private int $taskId = 0;

    public function getRaftCommandIndex(): int
    {
        return $this->raftCommandIndex;
    }

    public function setRaftCommandIndex(int $raftCommandIndex): void
    {
        $this->raftCommandIndex = $raftCommandIndex;
    }

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function setTaskId(int $taskId): void
    {
        $this->taskId = $taskId;
    }
}
