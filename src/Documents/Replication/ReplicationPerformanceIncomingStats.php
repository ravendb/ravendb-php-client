<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReplicationPerformanceIncomingStats
{
    #[SerializedName("Source")]
    private ?string $source = null;

    #[SerializedName("Performance")]
    private ?IncomingReplicationPerformanceStatsArray $performance = null;

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): void
    {
        $this->source = $source;
    }

    public function getPerformance(): ?IncomingReplicationPerformanceStatsArray
    {
        return $this->performance;
    }

    public function setPerformance(?IncomingReplicationPerformanceStatsArray $performance): void
    {
        $this->performance = $performance;
    }
}
