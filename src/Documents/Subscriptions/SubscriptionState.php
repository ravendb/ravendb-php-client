<?php

namespace RavenDB\Documents\Subscriptions;

use DateTime;
use RavenDB\Documents\DataArchival\ArchivedDataProcessingBehavior;
use Symfony\Component\Serializer\Attribute\SerializedName;

class SubscriptionState
{
    public const SUBSCRIPTION_PREFIX = "subscriptions/";

    #[SerializedName("Query")]
    private ?string $query = null;
    #[SerializedName("ChangeVectorForNextBatchStartingPoint")]
    private ?string $changeVectorForNextBatchStartingPoint = null;
    #[SerializedName("SubscriptionId")]
    private ?int $subscriptionId = null;
    #[SerializedName("SubscriptionName")]
    private ?string $subscriptionName = null;
    #[SerializedName("MentorNode")]
    private ?string $mentorNode = null;
    #[SerializedName("PinToMentorNode")]
    private bool $pinToMentorNode = false;
    #[SerializedName("LastBatchAckTime")]
    private ?DateTime $lastBatchAckTime = null;
    #[SerializedName("LastClientConnectionTime")]
    private ?DateTime $lastClientConnectionTime = null;
    #[SerializedName("Disabled")]
    private bool $disabled = false;
    #[SerializedName("RaftCommandIndex")]
    private ?int $raftCommandIndex = null;
    #[SerializedName("NodeTag")]
    private ?string $nodeTag = null;
    #[SerializedName("ArchivedDataProcessingBehavior")]
    private ?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior = null;
    #[SerializedName("ShardingState")]
    private ?SubscriptionShardingState $shardingState = null;

    public static function generateSubscriptionItemKeyName(string $databaseName, string $subscriptionName): string
    {
        return self::generateSubscriptionPrefix($databaseName) . $subscriptionName;
    }

    public static function generateSubscriptionPrefix(string $databaseName): string
    {
        return $databaseName . "/" . self::SUBSCRIPTION_PREFIX;
    }

    public function getQuery(): ?string
    {
        return $this->query;
    }

    public function setQuery(?string $query): void
    {
        $this->query = $query;
    }

    public function getChangeVectorForNextBatchStartingPoint(): ?string
    {
        return $this->changeVectorForNextBatchStartingPoint;
    }

    public function setChangeVectorForNextBatchStartingPoint(?string $changeVectorForNextBatchStartingPoint): void
    {
        $this->changeVectorForNextBatchStartingPoint = $changeVectorForNextBatchStartingPoint;
    }

    public function getSubscriptionId(): ?int
    {
        return $this->subscriptionId;
    }

    public function setSubscriptionId(?int $subscriptionId): void
    {
        $this->subscriptionId = $subscriptionId;
    }

    public function getSubscriptionName(): ?string
    {
        return $this->subscriptionName;
    }

    public function setSubscriptionName(?string $subscriptionName): void
    {
        $this->subscriptionName = $subscriptionName;
    }

    public function getMentorNode(): ?string
    {
        return $this->mentorNode;
    }

    public function setMentorNode(?string $mentorNode): void
    {
        $this->mentorNode = $mentorNode;
    }

    public function isPinToMentorNode(): bool
    {
        return $this->pinToMentorNode;
    }

    public function setPinToMentorNode(bool $pinToMentorNode): void
    {
        $this->pinToMentorNode = $pinToMentorNode;
    }

    public function getLastBatchAckTime(): ?DateTime
    {
        return $this->lastBatchAckTime;
    }

    public function setLastBatchAckTime(?DateTime $lastBatchAckTime): void
    {
        $this->lastBatchAckTime = $lastBatchAckTime;
    }

    public function getLastClientConnectionTime(): ?DateTime
    {
        return $this->lastClientConnectionTime;
    }

    public function setLastClientConnectionTime(?DateTime $lastClientConnectionTime): void
    {
        $this->lastClientConnectionTime = $lastClientConnectionTime;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getRaftCommandIndex(): ?int
    {
        return $this->raftCommandIndex;
    }

    public function setRaftCommandIndex(?int $raftCommandIndex): void
    {
        $this->raftCommandIndex = $raftCommandIndex;
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function getArchivedDataProcessingBehavior(): ?ArchivedDataProcessingBehavior
    {
        return $this->archivedDataProcessingBehavior;
    }

    public function setArchivedDataProcessingBehavior(?ArchivedDataProcessingBehavior $archivedDataProcessingBehavior): void
    {
        $this->archivedDataProcessingBehavior = $archivedDataProcessingBehavior;
    }

    public function getShardingState(): ?SubscriptionShardingState
    {
        return $this->shardingState;
    }

    public function setShardingState(?SubscriptionShardingState $shardingState): void
    {
        $this->shardingState = $shardingState;
    }

    public function getTaskKey(): ?int
    {
        return $this->subscriptionId;
    }

    public function getDefaultTaskName(): ?string
    {
        return $this->subscriptionName;
    }

    public function getTaskName(): ?string
    {
        return $this->subscriptionName;
    }

    public function isResourceIntensive(): bool
    {
        return false;
    }

    public function isPinnedToMentorNode(): bool
    {
        return $this->pinToMentorNode;
    }
}
