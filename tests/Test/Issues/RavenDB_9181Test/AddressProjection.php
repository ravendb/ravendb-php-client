<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9181Test;

use tests\RavenDB\Infrastructure\Entity\Address;

class AddressProjection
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
