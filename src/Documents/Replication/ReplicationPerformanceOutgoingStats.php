<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReplicationPerformanceOutgoingStats
{
    #[SerializedName("Destination")]
    private ?string $destination = null;

    #[SerializedName("Performance")]
    private ?OutgoingReplicationPerformanceStatsArray $performance = null;

    public function getDestination(): ?string
    {
        return $this->destination;
    }

    public function setDestination(?string $destination): void
    {
        $this->destination = $destination;
    }

    public function getPerformance(): ?OutgoingReplicationPerformanceStatsArray
    {
        return $this->performance;
    }

    public function setPerformance(?OutgoingReplicationPerformanceStatsArray $performance): void
    {
        $this->performance = $performance;
    }
}
