<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13434Test;

class GeekPerson
{
    private ?string $name = null;
    private ?array $favoritePrimes = null;

    public static function create(string $name, array $favoritePrimes): GeekPerson
    {
        $person = new GeekPerson();
        $person->name = $name;
        $person->favoritePrimes = $favoritePrimes;
        return $person;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getFavoritePrimes(): ?array
    {
        return $this->favoritePrimes;
    }

    public function setFavoritePrimes(?array $favoritePrimes): void
    {
        $this->favoritePrimes = $favoritePrimes;
    }
}
