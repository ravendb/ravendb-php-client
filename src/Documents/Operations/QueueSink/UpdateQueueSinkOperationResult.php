<?php

namespace RavenDB\Documents\Operations\QueueSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class UpdateQueueSinkOperationResult
{
    #[SerializedName("RaftCommandIndex")]
    private ?int $raftCommandIndex = null;

    #[SerializedName("TaskId")]
    private ?int $taskId = null;

    public function getRaftCommandIndex(): ?int
    {
        return $this->raftCommandIndex;
    }

    public function setRaftCommandIndex(?int $raftCommandIndex): void
    {
        $this->raftCommandIndex = $raftCommandIndex;
    }

    public function getTaskId(): ?int
    {
        return $this->taskId;
    }

    public function setTaskId(?int $taskId): void
    {
        $this->taskId = $taskId;
    }
}
