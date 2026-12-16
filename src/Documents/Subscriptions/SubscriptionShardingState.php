<?php

namespace RavenDB\Documents\Subscriptions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class SubscriptionShardingState
{
    #[SerializedName("ChangeVectorForNextBatchStartingPointPerShard")]
    private ?array $changeVectorForNextBatchStartingPointPerShard = null;
    #[SerializedName("NodeTagPerShard")]
    private ?array $nodeTagPerShard = null;
    #[SerializedName("ProcessedChangeVectorPerBucket")]
    private ?array $processedChangeVectorPerBucket = null;
    #[SerializedName("ChangeVectorForNextBatchStartingPointForOrchestrator")]
    private ?string $changeVectorForNextBatchStartingPointForOrchestrator = null;

    public function getChangeVectorForNextBatchStartingPointPerShard(): ?array
    {
        return $this->changeVectorForNextBatchStartingPointPerShard;
    }

    public function setChangeVectorForNextBatchStartingPointPerShard(?array $changeVectorForNextBatchStartingPointPerShard): void
    {
        $this->changeVectorForNextBatchStartingPointPerShard = $changeVectorForNextBatchStartingPointPerShard;
    }

    public function getNodeTagPerShard(): ?array
    {
        return $this->nodeTagPerShard;
    }

    public function setNodeTagPerShard(?array $nodeTagPerShard): void
    {
        $this->nodeTagPerShard = $nodeTagPerShard;
    }

    public function getProcessedChangeVectorPerBucket(): ?array
    {
        return $this->processedChangeVectorPerBucket;
    }

    public function setProcessedChangeVectorPerBucket(?array $processedChangeVectorPerBucket): void
    {
        $this->processedChangeVectorPerBucket = $processedChangeVectorPerBucket;
    }

    public function getChangeVectorForNextBatchStartingPointForOrchestrator(): ?string
    {
        return $this->changeVectorForNextBatchStartingPointForOrchestrator;
    }

    public function setChangeVectorForNextBatchStartingPointForOrchestrator(?string $changeVectorForNextBatchStartingPointForOrchestrator): void
    {
        $this->changeVectorForNextBatchStartingPointForOrchestrator = $changeVectorForNextBatchStartingPointForOrchestrator;
    }
}
