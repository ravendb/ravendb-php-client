<?php

namespace tests\RavenDB\Test\Issues\RDBC_161Test;

class User
{
    private ?string $password = null;

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }
}
