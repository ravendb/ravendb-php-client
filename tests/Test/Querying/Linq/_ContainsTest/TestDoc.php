<?php

namespace tests\RavenDB\Test\Querying\Linq\_ContainsTest;

class TestDoc
{
    private ?string $someProperty = null;
    private ?array $stringArray = null;

    public function getSomeProperty(): ?string
    {
        return $this->someProperty;
    }

    public function setSomeProperty(?string $someProperty): void
    {
        $this->someProperty = $someProperty;
    }

    public function getStringArray(): ?array
    {
        return $this->stringArray;
    }

    public function setStringArray(?array $stringArray): void
    {
        $this->stringArray = $stringArray;
    }
}
