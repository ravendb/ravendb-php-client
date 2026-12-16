<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Http\ResultInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ReplicationPerformance implements ResultInterface
{
    #[SerializedName("Outgoing")]
    private ?ReplicationPerformanceOutgoingStatsArray $outgoing = null;

    #[SerializedName("Incoming")]
    private ?ReplicationPerformanceIncomingStatsArray $incoming = null;

    public function getOutgoing(): ?ReplicationPerformanceOutgoingStatsArray
    {
        return $this->outgoing;
    }

    public function setOutgoing(?ReplicationPerformanceOutgoingStatsArray $outgoing): void
    {
        $this->outgoing = $outgoing;
    }

    public function getIncoming(): ?ReplicationPerformanceIncomingStatsArray
    {
        return $this->incoming;
    }

    public function setIncoming(?ReplicationPerformanceIncomingStatsArray $incoming): void
    {
        $this->incoming = $incoming;
    }
}
