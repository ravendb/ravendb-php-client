<?php

namespace RavenDB\Documents\Operations\Backups;

use DateTimeImmutable;
use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class PeriodicBackupStatus
{
    #[SerializedName("TaskId")]
    private int $taskId = 0;

    #[SerializedName("BackupType")]
    private ?BackupType $backupType = null;

    #[SerializedName("IsFull")]
    private bool $full = false;

    #[SerializedName("NodeTag")]
    private ?string $nodeTag = null;

    #[SerializedName("DelayUntil")]
    private ?DateTimeInterface $delayUntil = null;

    #[SerializedName("OriginalBackupTime")]
    private ?DateTimeInterface $originalBackupTime = null;

    #[SerializedName("LastFullBackup")]
    private ?DateTimeInterface $lastFullBackup = null;

    #[SerializedName("LastIncrementalBackup")]
    private ?DateTimeInterface $lastIncrementalBackup = null;

    #[SerializedName("LastFullBackupInternal")]
    private ?DateTimeInterface $lastFullBackupInternal = null;

    #[SerializedName("LastIncrementalBackupInternal")]
    private ?DateTimeInterface $lastIncrementalBackupInternal = null;

    #[SerializedName("LocalBackup")]
    private ?LocalBackup $localBackup = null;

    #[SerializedName("UploadToS3")]
    private ?UploadToS3 $uploadToS3 = null;

    #[SerializedName("UploadToGlacier")]
    private ?UploadToGlacier $uploadToGlacier = null;

    #[SerializedName("UploadToAzure")]
    private ?UploadToAzure $uploadToAzure = null;

    #[SerializedName("UploadToGoogleCloud")]
    private ?UploadToGoogleCloud $uploadToGoogleCloud = null;

    #[SerializedName("UploadToFtp")]
    private ?UploadToFtp $uploadToFtp = null;

    #[SerializedName("LastEtag")]
    private ?int $lastEtag = null;

    #[SerializedName("LastDatabaseChangeVector")]
    private ?string $lastDatabaseChangeVector = null;

    #[SerializedName("LastRaftIndex")]
    private ?LastRaftIndex $lastRaftIndex = null;

    #[SerializedName("FolderName")]
    private ?string $folderName = null;

    #[SerializedName("DurationInMs")]
    private ?int $durationInMs = null;

    #[SerializedName("LocalRetentionDurationInMs")]
    private ?int $localRetentionDurationInMs = null;

    #[SerializedName("Version")]
    private int $version = 0;

    #[SerializedName("Error")]
    private ?Error $error = null;

    #[SerializedName("LastOperationId")]
    private ?int $lastOperationId = null;

    #[SerializedName("IsEncrypted")]
    private bool $encrypted = false;

    public const PREFIX = 'periodic-backups/';

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function setTaskId(int $taskId): void
    {
        $this->taskId = $taskId;
    }

    public function getBackupType(): ?BackupType
    {
        return $this->backupType;
    }

    public function setBackupType(?BackupType $backupType): void
    {
        $this->backupType = $backupType;
    }

    public function isFull(): bool
    {
        return $this->full;
    }

    public function setFull(bool $full): void
    {
        $this->full = $full;
    }

    public function getNodeTag(): ?string
    {
        return $this->nodeTag;
    }

    public function setNodeTag(?string $nodeTag): void
    {
        $this->nodeTag = $nodeTag;
    }

    public function getDelayUntil(): ?DateTimeInterface
    {
        return $this->delayUntil;
    }

    public function setDelayUntil(?DateTimeInterface $delayUntil): void
    {
        $this->delayUntil = $delayUntil;
    }

    public function getOriginalBackupTime(): ?DateTimeInterface
    {
        return $this->originalBackupTime;
    }

    public function setOriginalBackupTime(?DateTimeInterface $originalBackupTime): void
    {
        $this->originalBackupTime = $originalBackupTime;
    }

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

    public function getLastFullBackupInternal(): ?DateTimeInterface
    {
        return $this->lastFullBackupInternal;
    }

    public function setLastFullBackupInternal(?DateTimeInterface $lastFullBackupInternal): void
    {
        $this->lastFullBackupInternal = $lastFullBackupInternal;
    }

    public function getLastIncrementalBackupInternal(): ?DateTimeInterface
    {
        return $this->lastIncrementalBackupInternal;
    }

    public function setLastIncrementalBackupInternal(?DateTimeInterface $lastIncrementalBackupInternal): void
    {
        $this->lastIncrementalBackupInternal = $lastIncrementalBackupInternal;
    }

    public function getLocalBackup(): ?LocalBackup
    {
        return $this->localBackup;
    }

    public function setLocalBackup(?LocalBackup $localBackup): void
    {
        $this->localBackup = $localBackup;
    }

    public function getUploadToS3(): ?UploadToS3
    {
        return $this->uploadToS3;
    }

    public function setUploadToS3(?UploadToS3 $uploadToS3): void
    {
        $this->uploadToS3 = $uploadToS3;
    }

    public function getUploadToGlacier(): ?UploadToGlacier
    {
        return $this->uploadToGlacier;
    }

    public function setUploadToGlacier(?UploadToGlacier $uploadToGlacier): void
    {
        $this->uploadToGlacier = $uploadToGlacier;
    }

    public function getUploadToAzure(): ?UploadToAzure
    {
        return $this->uploadToAzure;
    }

    public function setUploadToAzure(?UploadToAzure $uploadToAzure): void
    {
        $this->uploadToAzure = $uploadToAzure;
    }

    public function getUploadToGoogleCloud(): ?UploadToGoogleCloud
    {
        return $this->uploadToGoogleCloud;
    }

    public function setUploadToGoogleCloud(?UploadToGoogleCloud $uploadToGoogleCloud): void
    {
        $this->uploadToGoogleCloud = $uploadToGoogleCloud;
    }

    public function getUploadToFtp(): ?UploadToFtp
    {
        return $this->uploadToFtp;
    }

    public function setUploadToFtp(?UploadToFtp $uploadToFtp): void
    {
        $this->uploadToFtp = $uploadToFtp;
    }

    public function getLastEtag(): ?int
    {
        return $this->lastEtag;
    }

    public function setLastEtag(?int $lastEtag): void
    {
        $this->lastEtag = $lastEtag;
    }

    public function getLastDatabaseChangeVector(): ?string
    {
        return $this->lastDatabaseChangeVector;
    }

    public function setLastDatabaseChangeVector(?string $lastDatabaseChangeVector): void
    {
        $this->lastDatabaseChangeVector = $lastDatabaseChangeVector;
    }

    public function getLastRaftIndex(): ?LastRaftIndex
    {
        return $this->lastRaftIndex;
    }

    public function setLastRaftIndex(?LastRaftIndex $lastRaftIndex): void
    {
        $this->lastRaftIndex = $lastRaftIndex;
    }

    public function getFolderName(): ?string
    {
        return $this->folderName;
    }

    public function setFolderName(?string $folderName): void
    {
        $this->folderName = $folderName;
    }

    public function getDurationInMs(): ?int
    {
        return $this->durationInMs;
    }

    public function setDurationInMs(?int $durationInMs): void
    {
        $this->durationInMs = $durationInMs;
    }

    public function getLocalRetentionDurationInMs(): ?int
    {
        return $this->localRetentionDurationInMs;
    }

    public function setLocalRetentionDurationInMs(?int $localRetentionDurationInMs): void
    {
        $this->localRetentionDurationInMs = $localRetentionDurationInMs;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function setVersion(int $version): void
    {
        $this->version = $version;
    }

    public function getError(): ?Error
    {
        return $this->error;
    }

    public function setError(?Error $error): void
    {
        $this->error = $error;
    }

    public function getLastOperationId(): ?int
    {
        return $this->lastOperationId;
    }

    public function setLastOperationId(?int $lastOperationId): void
    {
        $this->lastOperationId = $lastOperationId;
    }

    public function isEncrypted(): bool
    {
        return $this->encrypted;
    }

    public function setEncrypted(bool $encrypted): void
    {
        $this->encrypted = $encrypted;
    }

    #[Ignore]
    public function getEndTime(): ?DateTimeInterface
    {
        $start = $this->full ? $this->lastFullBackupInternal : $this->lastIncrementalBackupInternal;
        if ($start === null) {
            return null;
        }

        return DateTimeImmutable::createFromInterface($start)->modify('+' . ($this->durationInMs ?? 0) . ' milliseconds');
    }
}
