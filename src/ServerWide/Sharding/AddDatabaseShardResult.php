<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\ServerWide\DatabaseTopology;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AddDatabaseShardResult
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("ShardNumber")]
    private int $shardNumber = 0;

    #[SerializedName("ShardTopology")]
    private ?DatabaseTopology $shardTopology = null;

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

    public function getShardNumber(): int
    {
        return $this->shardNumber;
    }

    public function setShardNumber(int $shardNumber): void
    {
        $this->shardNumber = $shardNumber;
    }

    public function getShardTopology(): ?DatabaseTopology
    {
        return $this->shardTopology;
    }

    public function setShardTopology(?DatabaseTopology $shardTopology): void
    {
        $this->shardTopology = $shardTopology;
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
