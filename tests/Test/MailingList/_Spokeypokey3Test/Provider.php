<?php

namespace tests\RavenDB\Test\MailingList\_Spokeypokey3Test;

class Provider
{
    private ?string $id = null;
    private ?string $name = null;
    private ?array $practiceOffices = null;
    private ?array $categories = null;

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

    public function getPracticeOffices(): ?array
    {
        return $this->practiceOffices;
    }

    public function setPracticeOffices(?array $practiceOffices): void
    {
        $this->practiceOffices = $practiceOffices;
    }

    public function getCategories(): ?array
    {
        return $this->categories;
    }

    public function setCategories(?array $categories): void
    {
        $this->categories = $categories;
    }
}
