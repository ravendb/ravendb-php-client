<?php

namespace tests\RavenDB\Test\Issues\RavenDB_26145Test;

class Location
{
    private ?float $latitude = null;
    private ?float $longitude = null;
    private ?string $wkt = null;

    public static function of(float $latitude, float $longitude): Location
    {
        $location = new Location();
        $location->latitude = $latitude;
        $location->longitude = $longitude;
        $location->wkt = "POINT($longitude $latitude)";
        return $location;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(?float $latitude): void
    {
        $this->latitude = $latitude;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(?float $longitude): void
    {
        $this->longitude = $longitude;
    }

    public function getWkt(): ?string
    {
        return $this->wkt;
    }

    public function setWkt(?string $wkt): void
    {
        $this->wkt = $wkt;
    }
}
