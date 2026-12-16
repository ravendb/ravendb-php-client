<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10607Test;

class Result
{
    private ?string $id = null;
    private ?string $name = null;
    private ?int $depth = null;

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

    public function getDepth(): ?int
    {
        return $this->depth;
    }

    public function setDepth(?int $depth): void
    {
        $this->depth = $depth;
    }
}
