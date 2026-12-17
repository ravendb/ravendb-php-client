<?php

namespace tests\RavenDB\Test\Querying\Linq\_AnyTest;

class TestDoc
{
    private ?string $someProperty = null;
    private ?array $stringArray = null;
    private ?array $stringList = null;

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

    public function getStringList(): ?array
    {
        return $this->stringList;
    }

    public function setStringList(?array $stringList): void
    {
        $this->stringList = $stringList;
    }
}
