<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14589Test;

class User
{
    private ?string $id = null;
    private bool $active = false;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }
}
