<?php

namespace RavenDB\Documents\Operations\OngoingTasks;

use DateTime;
use RavenDB\Documents\Operations\Backups\BackupType;
use RavenDB\Documents\Operations\Backups\BackupUploadMode;
use RavenDB\Documents\Operations\Backups\RetentionPolicy;
use RavenDB\Type\StringList;
use Symfony\Component\Serializer\Attribute\SerializedName;

class OngoingTaskBackup extends OngoingTask
{
    #[SerializedName("BackupType")]
    private ?BackupType $backupType = null;

    #[SerializedName("BackupDestinations")]
    private ?StringList $backupDestinations = null;

    #[SerializedName("LastFullBackup")]
    private ?DateTime $lastFullBackup = null;

    #[SerializedName("LastIncrementalBackup")]
    private ?DateTime $lastIncrementalBackup = null;

    #[SerializedName("OnGoingBackup")]
    private ?RunningBackup $onGoingBackup = null;

    #[SerializedName("NextBackup")]
    private ?NextBackup $nextBackup = null;

    #[SerializedName("RetentionPolicy")]
    private ?RetentionPolicy $retentionPolicy = null;

    #[SerializedName("IsEncrypted")]
    private bool $encrypted = false;

    #[SerializedName("LastExecutingNodeTag")]
    private ?string $lastExecutingNodeTag = null;

    #[SerializedName("FullBackupFrequency")]
    private ?string $fullBackupFrequency = null;

    #[SerializedName("IncrementalBackupFrequency")]
    private ?string $incrementalBackupFrequency = null;

    #[SerializedName("BackupUploadMode")]
    private ?BackupUploadMode $backupUploadMode = null;

    #[SerializedName("HasCloudBackup")]
    private bool $hasCloudBackup = false;

    public function __construct()
    {
        $this->setTaskType(OngoingTaskType::backup());
    }

    public function getBackupType(): ?BackupType
    {
        return $this->backupType;
    }

    public function setBackupType(?BackupType $backupType): void
    {
        $this->backupType = $backupType;
    }

    public function getBackupDestinations(): ?StringList
    {
        return $this->backupDestinations;
    }

    public function setBackupDestinations(?StringList $backupDestinations): void
    {
        $this->backupDestinations = $backupDestinations;
    }

    public function getLastFullBackup(): ?DateTime
    {
        return $this->lastFullBackup;
    }

    public function setLastFullBackup(?DateTime $lastFullBackup): void
    {
        $this->lastFullBackup = $lastFullBackup;
    }

    public function getLastIncrementalBackup(): ?DateTime
    {
        return $this->lastIncrementalBackup;
    }

    public function setLastIncrementalBackup(?DateTime $lastIncrementalBackup): void
    {
        $this->lastIncrementalBackup = $lastIncrementalBackup;
    }

    public function getOnGoingBackup(): ?RunningBackup
    {
        return $this->onGoingBackup;
    }

    public function setOnGoingBackup(?RunningBackup $onGoingBackup): void
    {
        $this->onGoingBackup = $onGoingBackup;
    }

    public function getNextBackup(): ?NextBackup
    {
        return $this->nextBackup;
    }

    public function setNextBackup(?NextBackup $nextBackup): void
    {
        $this->nextBackup = $nextBackup;
    }

    public function getRetentionPolicy(): ?RetentionPolicy
    {
        return $this->retentionPolicy;
    }

    public function setRetentionPolicy(?RetentionPolicy $retentionPolicy): void
    {
        $this->retentionPolicy = $retentionPolicy;
    }

    public function isEncrypted(): bool
    {
        return $this->encrypted;
    }

    public function setEncrypted(bool $encrypted): void
    {
        $this->encrypted = $encrypted;
    }

    public function getLastExecutingNodeTag(): ?string
    {
        return $this->lastExecutingNodeTag;
    }

    public function setLastExecutingNodeTag(?string $lastExecutingNodeTag): void
    {
        $this->lastExecutingNodeTag = $lastExecutingNodeTag;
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

    public function getBackupUploadMode(): ?BackupUploadMode
    {
        return $this->backupUploadMode;
    }

    public function setBackupUploadMode(?BackupUploadMode $backupUploadMode): void
    {
        $this->backupUploadMode = $backupUploadMode;
    }

    public function hasCloudBackup(): bool
    {
        return $this->hasCloudBackup;
    }

    public function setHasCloudBackup(bool $hasCloudBackup): void
    {
        $this->hasCloudBackup = $hasCloudBackup;
    }
}
