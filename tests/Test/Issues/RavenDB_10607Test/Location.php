<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10607Test;

class Location
{
    private ?string $id = null;
    private ?string $name = null;
    private ?array $locationParents = null;

    public function __construct(?array $locationParents = null)
    {
        $this->locationParents = $locationParents;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getLocationParents(): ?array
    {
        return $this->locationParents;
    }

    public function setLocationParents(?array $locationParents): void
    {
        $this->locationParents = $locationParents;
    }
}
