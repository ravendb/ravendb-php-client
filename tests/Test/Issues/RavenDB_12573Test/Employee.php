<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12573Test;

class Employee
{
    private ?Address $address = null;

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): void
    {
        $this->address = $address;
    }
}
