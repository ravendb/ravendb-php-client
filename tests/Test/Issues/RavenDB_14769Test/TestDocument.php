<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14769Test;

class TestDocument
{
    private ?string $name = null;
    private int $number = 0;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getNumber(): int
    {
        return $this->number;
    }

    public function setNumber(int $number): void
    {
        $this->number = $number;
    }
}
