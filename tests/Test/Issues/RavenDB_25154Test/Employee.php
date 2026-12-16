<?php

namespace tests\RavenDB\Test\Issues\RavenDB_25154Test;

use tests\RavenDB\Infrastructure\Entity\Address;

class Employee
{
    private ?string $id = null;
    private ?string $firstName = null;
    private ?Address $address = null;

    public function __construct(?string $firstName = null, ?Address $address = null)
    {
        $this->firstName = $firstName;
        $this->address = $address;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): void
    {
        $this->address = $address;
    }
}
