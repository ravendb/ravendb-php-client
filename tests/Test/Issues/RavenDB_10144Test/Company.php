<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10144Test;

class Company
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
