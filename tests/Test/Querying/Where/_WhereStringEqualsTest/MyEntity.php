<?php

namespace tests\RavenDB\Test\Querying\Where\_WhereStringEqualsTest;

class MyEntity
{
    private ?string $stringData = null;

    public function __construct(?string $stringData = null)
    {
        $this->stringData = $stringData;
    }

    public function getStringData(): ?string
    {
        return $this->stringData;
    }

    public function setStringData(?string $stringData): void
    {
        $this->stringData = $stringData;
    }
}
