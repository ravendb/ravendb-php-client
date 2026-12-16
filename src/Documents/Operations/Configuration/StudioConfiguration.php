<?php

namespace RavenDB\Documents\Operations\Configuration;

use Symfony\Component\Serializer\Attribute\SerializedName;

class StudioConfiguration
{
    #[SerializedName("Disabled")]
    private bool $disabled = false;

    #[SerializedName("DisableAutoIndexCreation")]
    private bool $disableAutoIndexCreation = false;

    #[SerializedName("Environment")]
    private ?StudioEnvironment $environment = null;

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function isDisableAutoIndexCreation(): bool
    {
        return $this->disableAutoIndexCreation;
    }

    public function setDisableAutoIndexCreation(bool $disableAutoIndexCreation): void
    {
        $this->disableAutoIndexCreation = $disableAutoIndexCreation;
    }

    public function getEnvironment(): ?StudioEnvironment
    {
        return $this->environment;
    }

    public function setEnvironment(?StudioEnvironment $environment): void
    {
        $this->environment = $environment;
    }
}
