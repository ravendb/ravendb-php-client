<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19541Test;

class FullData
{
    private ?string $firstName = null;
    private ?string $lastName = null;
    private int $age = 0;
    private ?string $favoriteFood = null;
    private ?string $city = null;
    private ?string $street = null;
    private ?array $props = null;

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        $this->age = $age;
    }

    public function getFavoriteFood(): ?string
    {
        return $this->favoriteFood;
    }

    public function setFavoriteFood(?string $favoriteFood): void
    {
        $this->favoriteFood = $favoriteFood;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): void
    {
        $this->city = $city;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): void
    {
        $this->street = $street;
    }

    public function getProps(): ?array
    {
        return $this->props;
    }

    public function setProps(?array $props): void
    {
        $this->props = $props;
    }
}
