<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class S3Settings extends AmazonSettings
{
    #[SerializedName("BucketName")]
    private ?string $bucketName = null;

    #[SerializedName("CustomServerUrl")]
    private ?string $customServerUrl = null;

    #[SerializedName("ForcePathStyle")]
    private bool $forcePathStyle = false;

    #[SerializedName("StorageClass")]
    private ?S3StorageClass $storageClass = null;

    #[SerializedName("DisableChecksumValidation")]
    private bool $disableChecksumValidation = false;

    public function getBucketName(): ?string
    {
        return $this->bucketName;
    }

    public function setBucketName(?string $bucketName): void
    {
        $this->bucketName = $bucketName;
    }

    public function getCustomServerUrl(): ?string
    {
        return $this->customServerUrl;
    }

    public function setCustomServerUrl(?string $customServerUrl): void
    {
        $this->customServerUrl = $customServerUrl;
    }

    public function isForcePathStyle(): bool
    {
        return $this->forcePathStyle;
    }

    public function setForcePathStyle(bool $forcePathStyle): void
    {
        $this->forcePathStyle = $forcePathStyle;
    }

    public function getStorageClass(): ?S3StorageClass
    {
        return $this->storageClass;
    }

    public function setStorageClass(?S3StorageClass $storageClass): void
    {
        $this->storageClass = $storageClass;
    }

    public function isDisableChecksumValidation(): bool
    {
        return $this->disableChecksumValidation;
    }

    public function setDisableChecksumValidation(bool $disableChecksumValidation): void
    {
        $this->disableChecksumValidation = $disableChecksumValidation;
    }
}
