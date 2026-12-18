<?php

namespace RavenDB\Documents\Commands\Batches;

use RavenDB\Type\Duration;

class BatchOptions
{
    private ?Duration $requestTimeout = null;
    private ?ReplicationBatchOptions $replicationOptions = null;
    private ?IndexBatchOptions $indexOptions = null;
    private ?ShardedBatchOptions $shardedOptions = null;

    public function getRequestTimeout(): ?Duration
    {
        return $this->requestTimeout;
    }

    public function setRequestTimeout(?Duration $requestTimeout): void
    {
        $this->requestTimeout = $requestTimeout;
    }

    public function getReplicationOptions(): ?ReplicationBatchOptions
    {
        return $this->replicationOptions;
    }

    public function setReplicationOptions(ReplicationBatchOptions $replicationOptions): void
    {
        $this->replicationOptions = $replicationOptions;
    }

    public function getIndexOptions(): ?IndexBatchOptions
    {
        return $this->indexOptions;
    }

    public function setIndexOptions(IndexBatchOptions $indexOptions): void
    {
        $this->indexOptions = $indexOptions;
    }

    public function getShardedOptions(): ?ShardedBatchOptions
    {
        return $this->shardedOptions;
    }

    public function setShardedOptions(?ShardedBatchOptions $shardedOptions): void
    {
        $this->shardedOptions = $shardedOptions;
    }
}
