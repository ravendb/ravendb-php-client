<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

class Person
{
    private ?string $name = null;
    private ?float $homeLat = null;
    private ?float $homeLng = null;
    private ?float $workLat = null;
    private ?float $workLng = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getHomeLat(): ?float
    {
        return $this->homeLat;
    }

    public function setHomeLat(?float $homeLat): void
    {
        $this->homeLat = $homeLat;
    }

    public function getHomeLng(): ?float
    {
        return $this->homeLng;
    }

    public function setHomeLng(?float $homeLng): void
    {
        $this->homeLng = $homeLng;
    }

    public function getWorkLat(): ?float
    {
        return $this->workLat;
    }

    public function setWorkLat(?float $workLat): void
    {
        $this->workLat = $workLat;
    }

    public function getWorkLng(): ?float
    {
        return $this->workLng;
    }

    public function setWorkLng(?float $workLng): void
    {
        $this->workLng = $workLng;
    }
}
