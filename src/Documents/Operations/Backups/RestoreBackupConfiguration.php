<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RestoreBackupConfiguration extends RestoreBackupConfigurationBase
{
    #[SerializedName("BackupLocation")]
    private ?string $backupLocation = null;

    public function __construct()
    {
        parent::__construct(RestoreType::local());
    }

    public function getBackupLocation(): ?string
    {
        return $this->backupLocation;
    }

    public function setBackupLocation(?string $backupLocation): void
    {
        $this->backupLocation = $backupLocation;
    }
}
