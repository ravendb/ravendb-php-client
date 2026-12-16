<?php

namespace RavenDB\ServerWide\Operations\Configuration;

use RavenDB\Documents\Operations\Configuration\StudioConfiguration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ServerWideStudioConfiguration extends StudioConfiguration
{
    #[SerializedName("ReplicationFactor")]
    private ?int $replicationFactor = null;

    public function getReplicationFactor(): ?int
    {
        return $this->replicationFactor;
    }

    public function setReplicationFactor(?int $replicationFactor): void
    {
        $this->replicationFactor = $replicationFactor;
    }
}
