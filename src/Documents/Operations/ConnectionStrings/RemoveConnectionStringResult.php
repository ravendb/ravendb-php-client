<?php

namespace RavenDB\Documents\Operations\ConnectionStrings;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RemoveConnectionStringResult
{
    #[SerializedName("RaftCommandIndex")]
    private ?int $raftCommandIndex = null;

    public function getRaftCommandIndex(): ?int
    {
        return $this->raftCommandIndex;
    }

    public function setRaftCommandIndex(?int $raftCommandIndex): void
    {
        $this->raftCommandIndex = $raftCommandIndex;
    }
}
