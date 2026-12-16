<?php

namespace tests\RavenDB\Test\Bugs\_WithAsTest;

class AgeAndEmail
{
    private ?int $age = null;
    private ?string $email = null;

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(?int $age): void
    {
        $this->age = $age;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }
}
