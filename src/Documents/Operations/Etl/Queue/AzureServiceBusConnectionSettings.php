<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AzureServiceBusConnectionSettings
{
    #[SerializedName("ConnectionString")]
    private ?string $connectionString = null;

    #[SerializedName("EntraId")]
    private ?AzureServiceBusEntraId $entraId = null;

    #[SerializedName("Passwordless")]
    private ?AzureServiceBusPasswordless $passwordless = null;

    public function getConnectionString(): ?string
    {
        return $this->connectionString;
    }

    public function setConnectionString(?string $connectionString): void
    {
        $this->connectionString = $connectionString;
    }

    public function getEntraId(): ?AzureServiceBusEntraId
    {
        return $this->entraId;
    }

    public function setEntraId(?AzureServiceBusEntraId $entraId): void
    {
        $this->entraId = $entraId;
    }

    public function getPasswordless(): ?AzureServiceBusPasswordless
    {
        return $this->passwordless;
    }

    public function setPasswordless(?AzureServiceBusPasswordless $passwordless): void
    {
        $this->passwordless = $passwordless;
    }
}
