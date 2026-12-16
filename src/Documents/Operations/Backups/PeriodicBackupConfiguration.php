<?php

namespace RavenDB\Documents\Operations\Backups;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class PeriodicBackupConfiguration extends BackupConfiguration
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("TaskId")]
    private int $taskId = 0;

    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("MentorNode")]
    private ?string $mentorNode = null;

    #[SerializedName("PinToMentorNode")]
    private bool $pinToMentorNode = false;

    #[SerializedName("RetentionPolicy")]
    private ?RetentionPolicy $retentionPolicy = null;

    #[SerializedName("CreatedAt")]
    private ?DateTimeInterface $createdAt = null;

    #[SerializedName("FullBackupFrequency")]
    private ?string $fullBackupFrequency = null;

    #[SerializedName("IncrementalBackupFrequency")]
    private ?string $incrementalBackupFrequency = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function setTaskId(int $taskId): void
    {
        $this->taskId = $taskId;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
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

    public function getRetentionPolicy(): ?RetentionPolicy
    {
        return $this->retentionPolicy;
    }

    public function setRetentionPolicy(?RetentionPolicy $retentionPolicy): void
    {
        $this->retentionPolicy = $retentionPolicy;
    }

    public function getCreatedAt(): ?DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?DateTimeInterface $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getFullBackupFrequency(): ?string
    {
        return $this->fullBackupFrequency;
    }

    public function setFullBackupFrequency(?string $fullBackupFrequency): void
    {
        $this->fullBackupFrequency = $fullBackupFrequency;
    }

    public function getIncrementalBackupFrequency(): ?string
    {
        return $this->incrementalBackupFrequency;
    }

    public function setIncrementalBackupFrequency(?string $incrementalBackupFrequency): void
    {
        $this->incrementalBackupFrequency = $incrementalBackupFrequency;
    }

    #[Ignore]
    public function getDefaultTaskName(): string
    {
        $destinations = $this->getFullBackupDestinations();

        return empty($destinations)
            ? $this->getBackupType() . " w/o destinations"
            : $this->getBackupType() . " to " . implode(", ", $destinations);
    }

    public function hasBackupFrequencyChanged(?PeriodicBackupConfiguration $other): bool
    {
        return $other === null
            || $other->fullBackupFrequency !== $this->fullBackupFrequency
            || $other->incrementalBackupFrequency !== $this->incrementalBackupFrequency;
    }

    public function validateDestinations(?string &$message = null): bool
    {
        if ($this->hasBackup() || $this->disabled) {
            $message = null;
            return true;
        }

        $message = "The backup configuration is enabled without target any destinations";
        return false;
    }
}
