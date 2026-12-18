<?php

namespace RavenDB\Documents\Commands\Batches;

use RavenDB\Documents\Session\ShardedBatchBehavior;

class ShardedBatchOptions
{
    private ?ShardedBatchBehavior $batchBehavior = null;

    public static function for(?ShardedBatchBehavior $behavior): ?ShardedBatchOptions
    {
        if ($behavior === null || $behavior->isDefault()) {
            return null;
        }

        $options = new ShardedBatchOptions();
        $options->setBatchBehavior($behavior);

        return $options;
    }

    public function getBatchBehavior(): ?ShardedBatchBehavior
    {
        return $this->batchBehavior;
    }

    public function setBatchBehavior(?ShardedBatchBehavior $batchBehavior): void
    {
        $this->batchBehavior = $batchBehavior;
    }
}
