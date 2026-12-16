<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22076Test;

use RavenDB\Documents\RavenVector;

class User
{
    private ?string $id = null;
    private ?string $name = null;
    private ?RavenVector $embedding = null;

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

    public function getEmbedding(): ?RavenVector
    {
        return $this->embedding;
    }

    public function setEmbedding(?RavenVector $embedding): void
    {
        $this->embedding = $embedding;
    }
}
