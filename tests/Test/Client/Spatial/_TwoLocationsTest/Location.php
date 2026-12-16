<?php

namespace tests\RavenDB\Test\Client\Spatial\_TwoLocationsTest;

class Location
{
    private ?float $lat = null;
    private ?float $lng = null;

    public function getLat(): ?float
    {
        return $this->lat;
    }

    public function setLat(?float $lat): void
    {
        $this->lat = $lat;
    }

    public function getLng(): ?float
    {
        return $this->lng;
    }

    public function setLng(?float $lng): void
    {
        $this->lng = $lng;
    }
}
