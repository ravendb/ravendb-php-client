<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21777Test;

class Entity
{
    private ?string $name = null;
    private ?array $members = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getMembers(): ?array
    {
        return $this->members;
    }

    public function setMembers(?array $members): void
    {
        $this->members = $members;
    }
}
