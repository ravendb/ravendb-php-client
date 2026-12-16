<?php

namespace RavenDB\Documents\Operations\Backups;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class BackupStatus
{
    #[SerializedName("LastFullBackup")]
    private ?DateTimeInterface $lastFullBackup = null;

    #[SerializedName("LastIncrementalBackup")]
    private ?DateTimeInterface $lastIncrementalBackup = null;

    #[SerializedName("FullBackupDurationInMs")]
    private ?int $fullBackupDurationInMs = null;

    #[SerializedName("IncrementalBackupDurationInMs")]
    private ?int $incrementalBackupDurationInMs = null;

    #[SerializedName("Exception")]
    private ?string $exception = null;

    public function getLastFullBackup(): ?DateTimeInterface
    {
        return $this->lastFullBackup;
    }

    public function setLastFullBackup(?DateTimeInterface $lastFullBackup): void
    {
        $this->lastFullBackup = $lastFullBackup;
    }

    public function getLastIncrementalBackup(): ?DateTimeInterface
    {
        return $this->lastIncrementalBackup;
    }

    public function setLastIncrementalBackup(?DateTimeInterface $lastIncrementalBackup): void
    {
        $this->lastIncrementalBackup = $lastIncrementalBackup;
    }

    public function getFullBackupDurationInMs(): ?int
    {
        return $this->fullBackupDurationInMs;
    }

    public function setFullBackupDurationInMs(?int $fullBackupDurationInMs): void
    {
        $this->fullBackupDurationInMs = $fullBackupDurationInMs;
    }

    public function getIncrementalBackupDurationInMs(): ?int
    {
        return $this->incrementalBackupDurationInMs;
    }

    public function setIncrementalBackupDurationInMs(?int $incrementalBackupDurationInMs): void
    {
        $this->incrementalBackupDurationInMs = $incrementalBackupDurationInMs;
    }

    public function getException(): ?string
    {
        return $this->exception;
    }

    public function setException(?string $exception): void
    {
        $this->exception = $exception;
    }
}
