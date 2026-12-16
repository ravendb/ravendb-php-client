<?php

namespace tests\RavenDB\Test\Bugs\_CustomizingIndexQueryTest;

class Address
{
    private ?string $town = null;

    public function getTown(): ?string
    {
        return $this->town;
    }

    public function setTown(?string $town): void
    {
        $this->town = $town;
    }
}
