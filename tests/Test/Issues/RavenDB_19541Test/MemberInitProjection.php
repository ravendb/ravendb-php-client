<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19541Test;

class MemberInitProjection
{
    private ?string $firstName = null;
    private ?string $favoriteFood = null;

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getFavoriteFood(): ?string
    {
        return $this->favoriteFood;
    }

    public function setFavoriteFood(?string $favoriteFood): void
    {
        $this->favoriteFood = $favoriteFood;
    }
}
