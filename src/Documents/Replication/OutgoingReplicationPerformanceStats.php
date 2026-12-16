<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class OutgoingReplicationPerformanceStats extends ReplicationPerformanceBase
{
    #[SerializedName("SendLastEtag")]
    protected ?int $sendLastEtag = null;

    #[SerializedName("LastAcceptedChangeVector")]
    protected ?string $lastAcceptedChangeVector = null;

    #[SerializedName("Storage")]
    protected ?OutgoingReplicationStorageStats $storage = null;

    #[SerializedName("Network")]
    protected ?OutgoingReplicationNetworkStats $network = null;

    public function getSendLastEtag(): ?int
    {
        return $this->sendLastEtag;
    }

    public function setSendLastEtag(?int $sendLastEtag): void
    {
        $this->sendLastEtag = $sendLastEtag;
    }

    public function getLastAcceptedChangeVector(): ?string
    {
        return $this->lastAcceptedChangeVector;
    }

    public function setLastAcceptedChangeVector(?string $lastAcceptedChangeVector): void
    {
        $this->lastAcceptedChangeVector = $lastAcceptedChangeVector;
    }

    public function getStorage(): ?OutgoingReplicationStorageStats
    {
        return $this->storage;
    }

    public function setStorage(?OutgoingReplicationStorageStats $storage): void
    {
        $this->storage = $storage;
    }

    public function getNetwork(): ?OutgoingReplicationNetworkStats
    {
        return $this->network;
    }

    public function setNetwork(?OutgoingReplicationNetworkStats $network): void
    {
        $this->network = $network;
    }
}
