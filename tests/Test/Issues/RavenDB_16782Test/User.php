<?php

namespace tests\RavenDB\Test\Issues\RavenDB_16782Test;

class User
{
    private ?string $dateTime = null;

    public function getDateTime(): ?string
    {
        return $this->dateTime;
    }

    public function setDateTime(?string $dateTime): void
    {
        $this->dateTime = $dateTime;
    }
}
