<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AzureQueueStorageConnectionSettings
{
    #[SerializedName("EntraId")]
    private ?EntraId $entraId = null;

    #[SerializedName("ConnectionString")]
    private ?string $connectionString = null;

    #[SerializedName("Passwordless")]
    private ?Passwordless $passwordless = null;

    public function getEntraId(): ?EntraId
    {
        return $this->entraId;
    }

    public function setEntraId(?EntraId $entraId): void
    {
        $this->entraId = $entraId;
    }

    public function getConnectionString(): ?string
    {
        return $this->connectionString;
    }

    public function setConnectionString(?string $connectionString): void
    {
        $this->connectionString = $connectionString;
    }

    public function getPasswordless(): ?Passwordless
    {
        return $this->passwordless;
    }

    public function setPasswordless(?Passwordless $passwordless): void
    {
        $this->passwordless = $passwordless;
    }
}
