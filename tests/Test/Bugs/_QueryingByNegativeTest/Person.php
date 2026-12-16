<?php

namespace tests\RavenDB\Test\Bugs\_QueryingByNegativeTest;

class Person
{
    private ?string $id = null;
    private ?int $age = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(?int $age): void
    {
        $this->age = $age;
    }
}
