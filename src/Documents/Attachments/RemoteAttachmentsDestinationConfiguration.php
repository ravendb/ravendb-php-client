<?php

namespace RavenDB\Documents\Attachments;

use RavenDB\Exceptions\IllegalStateException;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class RemoteAttachmentsDestinationConfiguration
{
    #[SerializedName("Disabled")]
    private bool $disabled = false;
    #[SerializedName("S3Settings")]
    private ?RemoteAttachmentsS3Settings $s3Settings = null;
    #[SerializedName("AzureSettings")]
    private ?RemoteAttachmentsAzureSettings $azureSettings = null;

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getS3Settings(): ?RemoteAttachmentsS3Settings
    {
        return $this->s3Settings;
    }

    public function setS3Settings(?RemoteAttachmentsS3Settings $s3Settings): void
    {
        $this->s3Settings = $s3Settings;
    }

    public function getAzureSettings(): ?RemoteAttachmentsAzureSettings
    {
        return $this->azureSettings;
    }

    public function setAzureSettings(?RemoteAttachmentsAzureSettings $azureSettings): void
    {
        $this->azureSettings = $azureSettings;
    }

    #[Ignore]
    public function hasUploader(): bool
    {
        if ($this->disabled) {
            return false;
        }

        return $this->isS3Configured() || $this->isAzureConfigured();
    }

    public function assertConfiguration(?string $key, ?string $databaseName = null): void
    {
        $databaseNameStr = empty($databaseName) ? '' : " for database '" . $databaseName . "'";

        if (!$this->isS3Configured() && !$this->isAzureConfigured()) {
            throw new IllegalStateException("Exactly one uploader for RemoteAttachmentsConfiguration" . $databaseNameStr . " must be configured.");
        }

        if ($this->isS3Configured() && $this->isAzureConfigured()) {
            throw new IllegalStateException("Only one uploader for RemoteAttachmentsConfiguration" . $databaseNameStr . " can be configured.");
        }
    }

    private function isS3Configured(): bool
    {
        return $this->s3Settings != null && $this->s3Settings->hasSettings();
    }

    private function isAzureConfigured(): bool
    {
        return $this->azureSettings != null && $this->azureSettings->hasSettings();
    }
}
