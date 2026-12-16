<?php

namespace RavenDB\ServerWide\Operations\Certificates;

use RavenDB\Type\StringArray;

class EditClientCertificateParameters
{
    private ?string $thumbprint = null;
    private ?DatabaseAccessArray $permissions = null;
    private ?string $name = null;
    private ?SecurityClearance $clearance = null;
    private bool $disabled = false;
    private ?StringArray $ssoServerPublicKeyPinningHashes = null;
    private ?bool $allowAnySsoServer = null;
    private ?SsoIdentifierArray $ssoIdentifiers = null;

    public function getThumbprint(): ?string
    {
        return $this->thumbprint;
    }

    public function setThumbprint(?string $thumbprint): void
    {
        $this->thumbprint = $thumbprint;
    }

    public function getPermissions(): ?DatabaseAccessArray
    {
        return $this->permissions;
    }

    public function setPermissions(?DatabaseAccessArray $permissions): void
    {
        $this->permissions = $permissions;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getClearance(): ?SecurityClearance
    {
        return $this->clearance;
    }

    public function setClearance(?SecurityClearance $clearance): void
    {
        $this->clearance = $clearance;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getSsoServerPublicKeyPinningHashes(): ?StringArray
    {
        return $this->ssoServerPublicKeyPinningHashes;
    }

    public function setSsoServerPublicKeyPinningHashes(?StringArray $ssoServerPublicKeyPinningHashes): void
    {
        $this->ssoServerPublicKeyPinningHashes = $ssoServerPublicKeyPinningHashes;
    }

    public function getAllowAnySsoServer(): ?bool
    {
        return $this->allowAnySsoServer;
    }

    public function setAllowAnySsoServer(?bool $allowAnySsoServer): void
    {
        $this->allowAnySsoServer = $allowAnySsoServer;
    }

    public function getSsoIdentifiers(): ?SsoIdentifierArray
    {
        return $this->ssoIdentifiers;
    }

    public function setSsoIdentifiers(?SsoIdentifierArray $ssoIdentifiers): void
    {
        $this->ssoIdentifiers = $ssoIdentifiers;
    }
}
