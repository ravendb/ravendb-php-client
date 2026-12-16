<?php

namespace tests\RavenDB\Test\Bugs\_QueryByTypeOnlyTest;

class Product
{
    private ?string $id = null;
    private ?string $name = null;
    private ?float $cost = null;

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

    public function getCost(): ?float
    {
        return $this->cost;
    }

    public function setCost(?float $cost): void
    {
        $this->cost = $cost;
    }
}
