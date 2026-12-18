<?php

namespace RavenDB\ServerWide\Sharding;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ShardBucketRange
{
    #[SerializedName("BucketRangeStart")]
    private int $bucketRangeStart = 0;

    #[SerializedName("ShardNumber")]
    private int $shardNumber = 0;

    public function getBucketRangeStart(): int
    {
        return $this->bucketRangeStart;
    }

    public function setBucketRangeStart(int $bucketRangeStart): void
    {
        $this->bucketRangeStart = $bucketRangeStart;
    }

    public function getShardNumber(): int
    {
        return $this->shardNumber;
    }

    public function setShardNumber(int $shardNumber): void
    {
        $this->shardNumber = $shardNumber;
    }
}
