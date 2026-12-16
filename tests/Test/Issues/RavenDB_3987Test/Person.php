<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3987Test;

class Person
{
    private ?string $name = null;
    private int $age = 0;

    public function __construct(?string $name = null, int $age = 0)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        $this->age = $age;
    }
}
