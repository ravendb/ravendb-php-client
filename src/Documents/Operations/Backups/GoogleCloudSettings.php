<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GoogleCloudSettings extends BackupSettings
{
    #[SerializedName("BucketName")]
    private ?string $bucketName = null;

    #[SerializedName("RemoteFolderName")]
    private ?string $remoteFolderName = null;

    #[SerializedName("GoogleCredentialsJson")]
    private ?string $googleCredentialsJson = null;

    public function getBucketName(): ?string
    {
        return $this->bucketName;
    }

    public function setBucketName(?string $bucketName): void
    {
        $this->bucketName = $bucketName;
    }

    public function getRemoteFolderName(): ?string
    {
        return $this->remoteFolderName;
    }

    public function setRemoteFolderName(?string $remoteFolderName): void
    {
        $this->remoteFolderName = $remoteFolderName;
    }

    public function getGoogleCredentialsJson(): ?string
    {
        return $this->googleCredentialsJson;
    }

    public function setGoogleCredentialsJson(?string $googleCredentialsJson): void
    {
        $this->googleCredentialsJson = $googleCredentialsJson;
    }
}
