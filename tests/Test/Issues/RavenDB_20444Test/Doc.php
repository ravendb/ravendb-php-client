<?php

namespace tests\RavenDB\Test\Issues\RavenDB_20444Test;

class Doc
{
    private ?string $id = null;
    private ?string $strVal = null;
    private ?float $numVal = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getStrVal(): ?string
    {
        return $this->strVal;
    }

    public function setStrVal(?string $strVal): void
    {
        $this->strVal = $strVal;
    }

    public function getNumVal(): ?float
    {
        return $this->numVal;
    }

    public function setNumVal(?float $numVal): void
    {
        $this->numVal = $numVal;
    }
}
