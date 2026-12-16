<?php

namespace RavenDB\Documents\Attachments;

use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class RemoteAttachmentsS3Settings implements RemoteAttachmentsSettingsInterface
{
    #[SerializedName("AwsAccessKey")]
    private ?string $awsAccessKey = null;
    #[SerializedName("AwsSecretKey")]
    private ?string $awsSecretKey = null;
    #[SerializedName("AwsSessionToken")]
    private ?string $awsSessionToken = null;
    #[SerializedName("AwsRegionName")]
    private ?string $awsRegionName = null;
    #[SerializedName("RemoteFolderName")]
    private ?string $remoteFolderName = null;
    #[SerializedName("DisableChecksumValidation")]
    private bool $disableChecksumValidation = false;
    #[SerializedName("BucketName")]
    private ?string $bucketName = null;
    #[SerializedName("CustomServerUrl")]
    private ?string $customServerUrl = null;
    #[SerializedName("ForcePathStyle")]
    private bool $forcePathStyle = false;
    #[SerializedName("StorageClass")]
    private ?string $storageClass = null;

    public function getAwsAccessKey(): ?string
    {
        return $this->awsAccessKey;
    }

    public function setAwsAccessKey(?string $awsAccessKey): void
    {
        $this->awsAccessKey = $awsAccessKey;
    }

    public function getAwsSecretKey(): ?string
    {
        return $this->awsSecretKey;
    }

    public function setAwsSecretKey(?string $awsSecretKey): void
    {
        $this->awsSecretKey = $awsSecretKey;
    }

    public function getAwsSessionToken(): ?string
    {
        return $this->awsSessionToken;
    }

    public function setAwsSessionToken(?string $awsSessionToken): void
    {
        $this->awsSessionToken = $awsSessionToken;
    }

    public function getAwsRegionName(): ?string
    {
        return $this->awsRegionName;
    }

    public function setAwsRegionName(?string $awsRegionName): void
    {
        $this->awsRegionName = $awsRegionName;
    }

    public function getRemoteFolderName(): ?string
    {
        return $this->remoteFolderName;
    }

    public function setRemoteFolderName(?string $remoteFolderName): void
    {
        $this->remoteFolderName = $remoteFolderName;
    }

    public function isDisableChecksumValidation(): bool
    {
        return $this->disableChecksumValidation;
    }

    public function setDisableChecksumValidation(bool $disableChecksumValidation): void
    {
        $this->disableChecksumValidation = $disableChecksumValidation;
    }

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

    public function getStorageClass(): ?string
    {
        return $this->storageClass;
    }

    public function setStorageClass(?string $storageClass): void
    {
        $this->storageClass = $storageClass;
    }

    #[Ignore]
    public function hasSettings(): bool
    {
        return !empty(trim($this->bucketName ?? ''));
    }
}
