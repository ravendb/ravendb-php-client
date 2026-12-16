<?php

namespace RavenDB\ServerWide\Operations;

use DateTime;
use Symfony\Component\Serializer\Attribute\SerializedName;

class BackupInfo
{
    #[SerializedName("LastBackup")]
    private ?DateTime $lastBackup = null;

    #[SerializedName("IntervalUntilNextBackupInSec")]
    private ?float $intervalUntilNextBackupInSec = null;

    #[SerializedName("BackupTaskType")]
    private ?string $backupTaskType = null;

    #[SerializedName("Destinations")]
    private ?array $destinations = null;

    public function getLastBackup(): ?DateTime
    {
        return $this->lastBackup;
    }

    public function setLastBackup(?DateTime $lastBackup): void
    {
        $this->lastBackup = $lastBackup;
    }

    public function getIntervalUntilNextBackupInSec(): ?float
    {
        return $this->intervalUntilNextBackupInSec;
    }

    public function setIntervalUntilNextBackupInSec(?float $intervalUntilNextBackupInSec): void
    {
        $this->intervalUntilNextBackupInSec = $intervalUntilNextBackupInSec;
    }

    public function getBackupTaskType(): ?string
    {
        return $this->backupTaskType;
    }

    public function setBackupTaskType(?string $backupTaskType): void
    {
        $this->backupTaskType = $backupTaskType;
    }

    public function getDestinations(): ?array
    {
        return $this->destinations;
    }

    public function setDestinations(?array $destinations): void
    {
        $this->destinations = $destinations;
    }
}
