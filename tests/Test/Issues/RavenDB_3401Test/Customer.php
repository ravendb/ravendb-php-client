<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3401Test;

class Customer
{
    private ?string $name = null;
    private ?string $address = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }
}
