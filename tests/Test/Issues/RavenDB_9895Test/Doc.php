<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9895Test;

class Doc
{
    private ?string $id = null;
    private ?string $strVal1 = null;
    private ?string $strVal2 = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getStrVal1(): ?string
    {
        return $this->strVal1;
    }

    public function setStrVal1(?string $strVal1): void
    {
        $this->strVal1 = $strVal1;
    }

    public function getStrVal2(): ?string
    {
        return $this->strVal2;
    }

    public function setStrVal2(?string $strVal2): void
    {
        $this->strVal2 = $strVal2;
    }
}
