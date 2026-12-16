<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3225Test;

use DateTime;

class TestDataObject
{
    private ?string $a = null;
    private ?string $b = null;
    private ?string $c = null;
    private ?DateTime $created = null;

    public function getA(): ?string
    {
        return $this->a;
    }

    public function setA(?string $a): void
    {
        $this->a = $a;
    }

    public function getB(): ?string
    {
        return $this->b;
    }

    public function setB(?string $b): void
    {
        $this->b = $b;
    }

    public function getC(): ?string
    {
        return $this->c;
    }

    public function setC(?string $c): void
    {
        $this->c = $c;
    }

    public function getCreated(): ?DateTime
    {
        return $this->created;
    }

    public function setCreated(?DateTime $created): void
    {
        $this->created = $created;
    }
}
