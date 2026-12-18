<?php

namespace RavenDB\ServerWide\Sharding;

use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ShardBucketMigration
{
    #[SerializedName("Status")]
    private ?MigrationStatus $status = null;

    #[SerializedName("Bucket")]
    private int $bucket = 0;

    #[SerializedName("SourceShard")]
    private int $sourceShard = 0;

    #[SerializedName("DestinationShard")]
    private int $destinationShard = 0;

    #[SerializedName("MigrationIndex")]
    private int $migrationIndex = 0;

    #[SerializedName("ConfirmationIndex")]
    private ?int $confirmationIndex = null;

    #[SerializedName("LastSourceChangeVector")]
    private ?string $lastSourceChangeVector = null;

    #[SerializedName("ConfirmedDestinations")]
    private ?array $confirmedDestinations = null;

    #[SerializedName("ConfirmedSourceCleanup")]
    private ?array $confirmedSourceCleanup = null;

    #[SerializedName("MentorNode")]
    private ?string $mentorNode = null;

    #[Ignore]
    public function isActive(): bool
    {
        return $this->status !== null && ($this->status->isMoved() || $this->status->isMoving());
    }

    #[Ignore]
    public function getTaskName(): string
    {
        return "Bucket '" . $this->bucket . "' migration from '" . $this->sourceShard . "' to '" . $this->destinationShard . "' @ " . $this->migrationIndex;
    }

    #[Ignore]
    public function getDefaultTaskName(): string
    {
        return $this->getTaskName();
    }

    #[Ignore]
    public function isResourceIntensive(): bool
    {
        return false;
    }

    #[Ignore]
    public function isPinnedToMentorNode(): bool
    {
        return false;
    }

    public function getStatus(): ?MigrationStatus
    {
        return $this->status;
    }

    public function setStatus(?MigrationStatus $status): void
    {
        $this->status = $status;
    }

    public function getBucket(): int
    {
        return $this->bucket;
    }

    public function setBucket(int $bucket): void
    {
        $this->bucket = $bucket;
    }

    public function getSourceShard(): int
    {
        return $this->sourceShard;
    }

    public function setSourceShard(int $sourceShard): void
    {
        $this->sourceShard = $sourceShard;
    }

    public function getDestinationShard(): int
    {
        return $this->destinationShard;
    }

    public function setDestinationShard(int $destinationShard): void
    {
        $this->destinationShard = $destinationShard;
    }

    public function getMigrationIndex(): int
    {
        return $this->migrationIndex;
    }

    public function setMigrationIndex(int $migrationIndex): void
    {
        $this->migrationIndex = $migrationIndex;
    }

    public function getConfirmationIndex(): ?int
    {
        return $this->confirmationIndex;
    }

    public function setConfirmationIndex(?int $confirmationIndex): void
    {
        $this->confirmationIndex = $confirmationIndex;
    }

    public function getLastSourceChangeVector(): ?string
    {
        return $this->lastSourceChangeVector;
    }

    public function setLastSourceChangeVector(?string $lastSourceChangeVector): void
    {
        $this->lastSourceChangeVector = $lastSourceChangeVector;
    }

    public function getConfirmedDestinations(): ?array
    {
        return $this->confirmedDestinations;
    }

    public function setConfirmedDestinations(?array $confirmedDestinations): void
    {
        $this->confirmedDestinations = $confirmedDestinations;
    }

    public function getConfirmedSourceCleanup(): ?array
    {
        return $this->confirmedSourceCleanup;
    }

    public function setConfirmedSourceCleanup(?array $confirmedSourceCleanup): void
    {
        $this->confirmedSourceCleanup = $confirmedSourceCleanup;
    }

    public function getMentorNode(): ?string
    {
        return $this->mentorNode;
    }

    public function setMentorNode(?string $mentorNode): void
    {
        $this->mentorNode = $mentorNode;
    }
}
