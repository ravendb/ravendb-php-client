<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AzureServiceBusEntraId
{
    #[SerializedName("Namespace")]
    private ?string $namespace = null;

    #[SerializedName("TenantId")]
    private ?string $tenantId = null;

    #[SerializedName("ClientId")]
    private ?string $clientId = null;

    #[SerializedName("ClientSecret")]
    private ?string $clientSecret = null;

    public function getNamespace(): ?string
    {
        return $this->namespace;
    }

    public function setNamespace(?string $namespace): void
    {
        $this->namespace = $namespace;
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
