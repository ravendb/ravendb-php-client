<?php

namespace tests\RavenDB\Test\Querying\Core\Entities;

class Camera
{
    private ?string $id = null;
    private ?string $manufacturer = null;
    private ?float $cost = null;
    private ?float $megapixels = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getManufacturer(): ?string
    {
        return $this->manufacturer;
    }

    public function setManufacturer(?string $manufacturer): void
    {
        $this->manufacturer = $manufacturer;
    }

    public function getCost(): ?float
    {
        return $this->cost;
    }

    public function setCost(?float $cost): void
    {
        $this->cost = $cost;
    }

    public function getMegapixels(): ?float
    {
        return $this->megapixels;
    }

    public function setMegapixels(?float $megapixels): void
    {
        $this->megapixels = $megapixels;
    }
}
