<?php

namespace RavenDB\ServerWide\Operations\Certificates;

use Symfony\Component\Serializer\Attribute\SerializedName;

class SsoIdentifier
{
    #[SerializedName("Provider")]
    private ?SsoProvider $provider = null;

    #[SerializedName("Domain")]
    private ?string $domain = null;

    #[SerializedName("Identifier")]
    private ?string $identifier = null;

    public function getProvider(): ?SsoProvider
    {
        return $this->provider;
    }

    public function setProvider(?SsoProvider $provider): void
    {
        $this->provider = $provider;
    }

    public function getDomain(): ?string
    {
        return $this->domain;
    }

    public function setDomain(?string $domain): void
    {
        $this->domain = $domain;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
    }
}
