<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RestoreFromGoogleCloudConfiguration extends RestoreBackupConfigurationBase
{
    #[SerializedName("Settings")]
    private GoogleCloudSettings $settings;

    public function __construct()
    {
        parent::__construct(RestoreType::googleCloud());
        $this->settings = new GoogleCloudSettings();
    }

    public function getSettings(): GoogleCloudSettings
    {
        return $this->settings;
    }

    public function setSettings(GoogleCloudSettings $settings): void
    {
        $this->settings = $settings;
    }

    public function __clone()
    {
        parent::__clone();
        $this->settings = clone $this->settings;
    }
}
