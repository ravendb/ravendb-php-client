<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Replication\ReplicationNode;
use RavenDB\Documents\Replication\ReplicationType;
use RavenDB\Type\Duration;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ExternalReplication extends ExternalReplicationBase
{
    #[SerializedName("DelayReplicationFor")]
    private ?Duration $delayReplicationFor = null;

    public function getReplicationType(): ReplicationType
    {
        return ReplicationType::external();
    }

    public function getDelayReplicationFor(): ?Duration
    {
        return $this->delayReplicationFor;
    }

    public function setDelayReplicationFor(?Duration $delayReplicationFor): void
    {
        $this->delayReplicationFor = $delayReplicationFor;
    }

    public function isEqualTo(ReplicationNode $other): bool
    {
        if (!$other instanceof ExternalReplication) {
            return false;
        }

        $otherDelay = $other->getDelayReplicationForOrZero();

        return parent::isEqualTo($other) && $this->getDelayReplicationForOrZero()->equals($otherDelay);
    }

    public function toJson(): array
    {
        $json = parent::toJson();
        $json['DelayReplicationFor'] = $this->getDelayReplicationForOrZero()->format();

        return $json;
    }

    private function getDelayReplicationForOrZero(): Duration
    {
        return $this->delayReplicationFor ?? Duration::zero();
    }
}
