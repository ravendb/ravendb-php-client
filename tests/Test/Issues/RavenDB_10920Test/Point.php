<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10920Test;

class Point
{
    private ?string $id = null;
    private float $latitude = 0;
    private float $longitude = 0;

    public static function create(float $latitude, float $longitude): Point
    {
        $point = new Point();
        $point->latitude = $latitude;
        $point->longitude = $longitude;
        return $point;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getLatitude(): float
    {
        return $this->latitude;
    }

    public function setLatitude(float $latitude): void
    {
        $this->latitude = $latitude;
    }

    public function getLongitude(): float
    {
        return $this->longitude;
    }

    public function setLongitude(float $longitude): void
    {
        $this->longitude = $longitude;
    }
}
