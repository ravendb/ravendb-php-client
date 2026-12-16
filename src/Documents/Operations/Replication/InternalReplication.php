<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Documents\Replication\ReplicationNode;
use RavenDB\Documents\Replication\ReplicationType;
use Symfony\Component\Serializer\Attribute\SerializedName;

class InternalReplication extends ReplicationNode
{
    #[SerializedName("NodeTag")]
    private ?string $nodeTag = null;

    public function getReplicationType(): ReplicationType
    {
        return ReplicationType::internal();
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function fromString(): string
    {
        return "[" . $this->nodeTag . "/" . $this->getUrl() . "]";
    }

    public function isEqualTo(ReplicationNode $other): bool
    {
        if (!$other instanceof InternalReplication) {
            return false;
        }

        return parent::isEqualTo($other) && self::equalsIgnoreCase($this->getUrl(), $other->getUrl());
    }

    public function toJson(): array
    {
        $json = parent::toJson();
        $json['NodeTag'] = $this->nodeTag;

        return $json;
    }
}
