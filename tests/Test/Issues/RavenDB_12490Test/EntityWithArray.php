<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12490Test;

class EntityWithArray
{
    private ?string $name = null;
    private array $numbers = [];
    private array $strings = [];

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getNumbers(): array
    {
        return $this->numbers;
    }

    public function setNumbers(array $numbers): void
    {
        $this->numbers = $numbers;
    }

    public function getStrings(): array
    {
        return $this->strings;
    }

    public function setStrings(array $strings): void
    {
        $this->strings = $strings;
    }
}
