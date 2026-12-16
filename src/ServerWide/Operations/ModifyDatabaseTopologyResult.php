<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Http\ResultInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ModifyDatabaseTopologyResult implements ResultInterface
{
    #[SerializedName("RaftCommandIndex")]
    private int $raftCommandIndex = 0;

    public function getRaftCommandIndex(): int
    {
        return $this->raftCommandIndex;
    }

    public function setRaftCommandIndex(int $raftCommandIndex): void
    {
        $this->raftCommandIndex = $raftCommandIndex;
    }
}
