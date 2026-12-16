<?php

namespace tests\RavenDB\Test\Bugs\_VeryBigResultSetTest;

class User
{
    private ?string $id = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }
}
