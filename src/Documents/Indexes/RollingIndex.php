<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RollingIndex
{
    #[SerializedName("ActiveDeployments")]
    private RollingIndexDeploymentArray $activeDeployments;

    #[SerializedName("RaftCommandIndex")]
    private ?int $raftCommandIndex = null;

    public function __construct()
    {
        $this->activeDeployments = new RollingIndexDeploymentArray();
    }

    public function getActiveDeployments(): RollingIndexDeploymentArray
    {
        return $this->activeDeployments;
    }

    public function setActiveDeployments(RollingIndexDeploymentArray $activeDeployments): void
    {
        $this->activeDeployments = $activeDeployments;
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
