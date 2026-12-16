<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GlacierSettings extends AmazonSettings
{
    #[SerializedName("VaultName")]
    private ?string $vaultName = null;

    public function getVaultName(): ?string
    {
        return $this->vaultName;
    }

    public function setVaultName(?string $vaultName): void
    {
        $this->vaultName = $vaultName;
    }
}
