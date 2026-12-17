<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10144Test;

class Address
{
    private ?string $country = null;
    private ?string $city = null;

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): void
    {
        $this->country = $country;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): void
    {
        $this->city = $city;
    }
}
