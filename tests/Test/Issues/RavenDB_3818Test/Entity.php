<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3818Test;

class Entity
{
    private ?string $id = null;
    private ?string $coordinates = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getCoordinates(): ?string
    {
        return $this->coordinates;
    }

    public function setCoordinates(?string $coordinates): void
    {
        $this->coordinates = $coordinates;
    }
}
