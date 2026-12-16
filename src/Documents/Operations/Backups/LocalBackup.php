<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class LocalBackup extends BackupStatus
{
    #[SerializedName("BackupDirectory")]
    private ?string $backupDirectory = null;

    #[SerializedName("FileName")]
    private ?string $fileName = null;

    #[SerializedName("TempFolderUsed")]
    private bool $tempFolderUsed = false;

    public function getBackupDirectory(): ?string
    {
        return $this->backupDirectory;
    }

    public function setBackupDirectory(?string $backupDirectory): void
    {
        $this->backupDirectory = $backupDirectory;
    }

    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    public function setFileName(?string $fileName): void
    {
        $this->fileName = $fileName;
    }

    public function isTempFolderUsed(): bool
    {
        return $this->tempFolderUsed;
    }

    public function setTempFolderUsed(bool $tempFolderUsed): void
    {
        $this->tempFolderUsed = $tempFolderUsed;
    }
}
