<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19541Test;

class ProjectionInto
{
    private ?string $firstName = null;
    private ?string $lastNameName = null;
    private int $age = 0;
    private ?string $favoriteFood = null;
    private ?array $props = null;

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastNameName(): ?string
    {
        return $this->lastNameName;
    }

    public function setLastNameName(?string $lastNameName): void
    {
        $this->lastNameName = $lastNameName;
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

    public function getProps(): ?array
    {
        return $this->props;
    }

    public function setProps(?array $props): void
    {
        $this->props = $props;
    }
}
