<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RestoreFromAzureConfiguration extends RestoreBackupConfigurationBase
{
    #[SerializedName("Settings")]
    private AzureSettings $settings;

    public function __construct()
    {
        parent::__construct(RestoreType::azure());
        $this->settings = new AzureSettings();
    }

    public function getSettings(): AzureSettings
    {
        return $this->settings;
    }

    public function setSettings(AzureSettings $settings): void
    {
        $this->settings = $settings;
    }

    public function __clone()
    {
        parent::__clone();
        $this->settings = clone $this->settings;
    }
}
