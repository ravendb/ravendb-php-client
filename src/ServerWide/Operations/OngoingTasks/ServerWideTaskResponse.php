<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ServerWideTaskResponse
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("RaftCommandIndex")]
    private ?int $raftCommandIndex = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getRaftCommandIndex(): ?int
    {
        return $this->raftCommandIndex;
    }

    public function setRaftCommandIndex(?int $raftCommandIndex): void
    {
        $this->raftCommandIndex = $raftCommandIndex;
    }
}
