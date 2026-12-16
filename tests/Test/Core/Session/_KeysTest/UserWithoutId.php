<?php

namespace tests\RavenDB\Test\Core\Session\_KeysTest;

class UserWithoutId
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
