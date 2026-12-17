<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12573Test;

class Address
{
    private ?string $country = null;

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): void
    {
        $this->country = $country;
    }
}
