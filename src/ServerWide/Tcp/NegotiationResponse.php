<?php

namespace RavenDB\ServerWide\Tcp;

class NegotiationResponse
{
    private int $version;
    private ?LicensedFeatures $licensedFeatures;

    public function __construct(int $version, ?LicensedFeatures $licensedFeatures)
    {
        $this->version = $version;
        $this->licensedFeatures = $licensedFeatures;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getLicensedFeatures(): ?LicensedFeatures
    {
        return $this->licensedFeatures;
    }
}
