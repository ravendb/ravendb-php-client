<?php

namespace tests\RavenDB\Test\Issues\RavenDB1261Test;

class Student
{
    private ?string $email = null;

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }
}
