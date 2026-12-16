<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class BackupEncryptionSettings
{
    #[SerializedName("Key")]
    private ?string $key = null;

    #[SerializedName("EncryptionMode")]
    private EncryptionMode $encryptionMode;

    public function __construct()
    {
        $this->encryptionMode = EncryptionMode::none();
    }

    public function getKey(): ?string
    {
        return $this->key;
    }

    public function setKey(?string $key): void
    {
        $this->key = $key;
    }

    public function getEncryptionMode(): EncryptionMode
    {
        return $this->encryptionMode;
    }

    public function setEncryptionMode(EncryptionMode $encryptionMode): void
    {
        $this->encryptionMode = $encryptionMode;
    }
}
