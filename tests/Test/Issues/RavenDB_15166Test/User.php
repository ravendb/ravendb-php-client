<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15166Test;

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
