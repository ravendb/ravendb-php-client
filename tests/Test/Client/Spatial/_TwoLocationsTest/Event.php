<?php

namespace tests\RavenDB\Test\Client\Spatial\_TwoLocationsTest;

class Event
{
    private ?string $name = null;
    private ?array $locations = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getLocations(): ?array
    {
        return $this->locations;
    }

    public function setLocations(?array $locations): void
    {
        $this->locations = $locations;
    }
}
