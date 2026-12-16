<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10538Test;

use DateTime;

class Foo
{
    private ?DateTime $dateIn = null;
    private ?int $age = null;

    public function getDateIn(): ?DateTime
    {
        return $this->dateIn;
    }

    public function setDateIn(?DateTime $dateIn): void
    {
        $this->dateIn = $dateIn;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(?int $age): void
    {
        $this->age = $age;
    }
}
