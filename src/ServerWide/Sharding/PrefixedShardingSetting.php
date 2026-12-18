<?php

namespace RavenDB\ServerWide\Sharding;

use Symfony\Component\Serializer\Attribute\SerializedName;

class PrefixedShardingSetting
{
    #[SerializedName("Prefix")]
    private ?string $prefix = null;

    #[SerializedName("Shards")]
    private ?array $shards = null;

    #[SerializedName("BucketRangeStart")]
    private int $bucketRangeStart = 0;

    public function __construct(?string $prefix = null)
    {
        $this->prefix = $prefix;
    }

    public function getPrefix(): ?string
    {
        return $this->prefix;
    }

    public function setPrefix(?string $prefix): void
    {
        $this->prefix = $prefix;
    }

    public function getShards(): ?array
    {
        return $this->shards;
    }

    public function setShards(?array $shards): void
    {
        $this->shards = $shards;
    }

    public function getBucketRangeStart(): int
    {
        return $this->bucketRangeStart;
    }

    public function setBucketRangeStart(int $bucketRangeStart): void
    {
        $this->bucketRangeStart = $bucketRangeStart;
    }
}
