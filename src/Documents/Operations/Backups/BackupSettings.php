<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class BackupSettings
{
    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("GetBackupConfigurationScript")]
    private ?GetBackupConfigurationScript $getBackupConfigurationScript = null;

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getGetBackupConfigurationScript(): ?GetBackupConfigurationScript
    {
        return $this->getBackupConfigurationScript;
    }

    public function setGetBackupConfigurationScript(?GetBackupConfigurationScript $getBackupConfigurationScript): void
    {
        $this->getBackupConfigurationScript = $getBackupConfigurationScript;
    }
}
