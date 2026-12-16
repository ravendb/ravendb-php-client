<?php

namespace tests\RavenDB\Test\MailingList\_NullableSortingTest;

class Blog
{
    private ?string $id = null;
    private ?float $price = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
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
