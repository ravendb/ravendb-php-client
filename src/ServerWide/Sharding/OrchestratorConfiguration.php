<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\ServerWide\OrchestratorTopology;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OrchestratorConfiguration
{
    #[SerializedName("Topology")]
    private ?OrchestratorTopology $topology = null;

    public function getTopology(): ?OrchestratorTopology
    {
        return $this->topology;
    }

    public function setTopology(?OrchestratorTopology $topology): void
    {
        $this->topology = $topology;
    }
}
