<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RestoreFromS3Configuration extends RestoreBackupConfigurationBase
{
    #[SerializedName("Settings")]
    private S3Settings $settings;

    public function __construct()
    {
        parent::__construct(RestoreType::s3());
        $this->settings = new S3Settings();
    }

    public function getSettings(): S3Settings
    {
        return $this->settings;
    }

    public function setSettings(S3Settings $settings): void
    {
        $this->settings = $settings;
    }

    public function __clone()
    {
        parent::__clone();
        $this->settings = clone $this->settings;
    }
}
