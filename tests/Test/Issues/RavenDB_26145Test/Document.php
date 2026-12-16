<?php

namespace tests\RavenDB\Test\Issues\RavenDB_26145Test;

class Document
{
    private ?string $name = null;
    private ?Location $location = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location): void
    {
        $this->location = $location;
    }
}
