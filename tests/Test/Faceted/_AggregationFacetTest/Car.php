<?php

namespace tests\RavenDB\Test\Faceted\_AggregationFacetTest;

class Car
{
    private ?string $id = null;
    private ?string $make = null;
    private ?int $year = null;
    private ?float $price = null;

    public static function create(string $make, int $year, float $price): Car
    {
        $car = new Car();
        $car->make = $make;
        $car->year = $year;
        $car->price = $price;
        return $car;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getMake(): ?string
    {
        return $this->make;
    }

    public function setMake(?string $make): void
    {
        $this->make = $make;
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(?int $year): void
    {
        $this->year = $year;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): void
    {
        $this->price = $price;
    }
}
