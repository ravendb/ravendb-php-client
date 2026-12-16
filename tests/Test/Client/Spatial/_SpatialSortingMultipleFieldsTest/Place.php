<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

class Place
{
    private ?string $name = null;
    private ?array $areas = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getAreas(): ?array
    {
        return $this->areas;
    }

    public function setAreas(?array $areas): void
    {
        $this->areas = $areas;
    }
}
