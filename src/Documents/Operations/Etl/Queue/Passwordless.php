<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Passwordless
{
    #[SerializedName("StorageAccountName")]
    private ?string $storageAccountName = null;

    public function getStorageAccountName(): ?string
    {
        return $this->storageAccountName;
    }

    public function setStorageAccountName(?string $storageAccountName): void
    {
        $this->storageAccountName = $storageAccountName;
    }
}
