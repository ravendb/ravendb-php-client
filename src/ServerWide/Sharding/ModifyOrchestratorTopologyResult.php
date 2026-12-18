<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\ServerWide\OrchestratorTopology;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ModifyOrchestratorTopologyResult
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("OrchestratorTopology")]
    private ?OrchestratorTopology $orchestratorTopology = null;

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

    public function getOrchestratorTopology(): ?OrchestratorTopology
    {
        return $this->orchestratorTopology;
    }

    public function setOrchestratorTopology(?OrchestratorTopology $orchestratorTopology): void
    {
        $this->orchestratorTopology = $orchestratorTopology;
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
