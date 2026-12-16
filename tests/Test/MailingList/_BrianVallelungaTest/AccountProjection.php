<?php

namespace tests\RavenDB\Test\MailingList\_BrianVallelungaTest;

class AccountProjection
{
    private ?string $id = null;
    private ?string $name = null;
    private ?string $favoriteColor = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getFavoriteColor(): ?string
    {
        return $this->favoriteColor;
    }

    public function setFavoriteColor(?string $favoriteColor): void
    {
        $this->favoriteColor = $favoriteColor;
    }
}
