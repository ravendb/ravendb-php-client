<?php

namespace RavenDB\ServerWide\Operations\ConnectionStrings;

use RavenDB\Http\ResultInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class RemoveServerWideConnectionStringResult implements ResultInterface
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
