<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AzureSettings extends BackupSettings
{
    #[SerializedName("StorageContainer")]
    private ?string $storageContainer = null;

    #[SerializedName("RemoteFolderName")]
    private ?string $remoteFolderName = null;

    #[SerializedName("AccountName")]
    private ?string $accountName = null;

    #[SerializedName("AccountKey")]
    private ?string $accountKey = null;

    #[SerializedName("SasToken")]
    private ?string $sasToken = null;

    public function getStorageContainer(): ?string
    {
        return $this->storageContainer;
    }

    public function setStorageContainer(?string $storageContainer): void
    {
        $this->storageContainer = $storageContainer;
    }

    public function getRemoteFolderName(): ?string
    {
        return $this->remoteFolderName;
    }

    public function setRemoteFolderName(?string $remoteFolderName): void
    {
        $this->remoteFolderName = $remoteFolderName;
    }

    public function getAccountName(): ?string
    {
        return $this->accountName;
    }

    public function setAccountName(?string $accountName): void
    {
        $this->accountName = $accountName;
    }

    public function getAccountKey(): ?string
    {
        return $this->accountKey;
    }

    public function setAccountKey(?string $accountKey): void
    {
        $this->accountKey = $accountKey;
    }

    public function getSasToken(): ?string
    {
        return $this->sasToken;
    }

    public function setSasToken(?string $sasToken): void
    {
        $this->sasToken = $sasToken;
    }
}
