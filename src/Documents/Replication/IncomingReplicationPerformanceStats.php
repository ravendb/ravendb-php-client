<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IncomingReplicationPerformanceStats extends ReplicationPerformanceBase
{
    #[SerializedName("ReceivedLastEtag")]
    protected ?int $receivedLastEtag = null;

    #[SerializedName("DatabaseChangeVector")]
    protected ?string $databaseChangeVector = null;

    #[SerializedName("Network")]
    protected ?IncomingReplicationNetworkStats $network = null;

    public function getReceivedLastEtag(): ?int
    {
        return $this->receivedLastEtag;
    }

    public function setReceivedLastEtag(?int $receivedLastEtag): void
    {
        $this->receivedLastEtag = $receivedLastEtag;
    }

    public function getDatabaseChangeVector(): ?string
    {
        return $this->databaseChangeVector;
    }

    public function setDatabaseChangeVector(?string $databaseChangeVector): void
    {
        $this->databaseChangeVector = $databaseChangeVector;
    }

    public function getNetwork(): ?IncomingReplicationNetworkStats
    {
        return $this->network;
    }

    public function setNetwork(?IncomingReplicationNetworkStats $network): void
    {
        $this->network = $network;
    }
}
