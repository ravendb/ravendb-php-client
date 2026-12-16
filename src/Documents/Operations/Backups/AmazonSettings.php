<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class AmazonSettings extends BackupSettings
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
}
