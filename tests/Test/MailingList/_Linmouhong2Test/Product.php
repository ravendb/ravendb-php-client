<?php

namespace tests\RavenDB\Test\MailingList\_Linmouhong2Test;

class Product
{
    private ?string $id = null;
    private ?string $name = null;
    private ?float $price = null;
    private ?CategoryReference $category = null;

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

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): void
    {
        $this->price = $price;
    }

    public function getCategory(): ?CategoryReference
    {
        return $this->category;
    }

    public function setCategory(?CategoryReference $category): void
    {
        $this->category = $category;
    }
}
