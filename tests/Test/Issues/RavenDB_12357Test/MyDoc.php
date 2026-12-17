<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12357Test;

class MyDoc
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
