<?php

namespace tests\RavenDB\Test\Issues\RavenDB921Test;

class User
{
    private bool $active = false;

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }
}
