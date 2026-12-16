<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use Symfony\Component\Serializer\Attribute\SerializedName;

class EntraId
{
    #[SerializedName("StorageAccountName")]
    private ?string $storageAccountName = null;

    #[SerializedName("TenantId")]
    private ?string $tenantId = null;

    #[SerializedName("ClientId")]
    private ?string $clientId = null;

    #[SerializedName("ClientSecret")]
    private ?string $clientSecret = null;

    public function getStorageAccountName(): ?string
    {
        return $this->storageAccountName;
    }

    public function setStorageAccountName(?string $storageAccountName): void
    {
        $this->storageAccountName = $storageAccountName;
    }

    public function getTenantId(): ?string
    {
        return $this->tenantId;
    }

    public function setTenantId(?string $tenantId): void
    {
        $this->tenantId = $tenantId;
    }

    public function getClientId(): ?string
    {
        return $this->clientId;
    }

    public function setClientId(?string $clientId): void
    {
        $this->clientId = $clientId;
    }

    public function getClientSecret(): ?string
    {
        return $this->clientSecret;
    }

    public function setClientSecret(?string $clientSecret): void
    {
        $this->clientSecret = $clientSecret;
    }
}
