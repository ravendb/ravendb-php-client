<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19286Test;

class User
{
    private ?string $name = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
