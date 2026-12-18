<?php

namespace RavenDB\Documents\Conventions;

use RavenDB\Documents\Session\ShardedBatchBehavior;

class ShardingConventions
{
    private DocumentConventions $conventions;
    private ShardedBatchBehavior $batchBehavior;

    public function __construct(DocumentConventions $conventions)
    {
        $this->conventions = $conventions;
        $this->batchBehavior = ShardedBatchBehavior::default();
    }

    public function getBatchBehavior(): ShardedBatchBehavior
    {
        return $this->batchBehavior;
    }

    public function setBatchBehavior(ShardedBatchBehavior $batchBehavior): void
    {
        $this->conventions->assertNotFrozen();

        $this->batchBehavior = $batchBehavior;
    }
}
