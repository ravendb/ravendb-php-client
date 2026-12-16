<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3460Test;

class Customer
{
    private int $number = 0;

    public function getNumber(): int
    {
        return $this->number;
    }

    public function setNumber(int $number): void
    {
        $this->number = $number;
    }
}
