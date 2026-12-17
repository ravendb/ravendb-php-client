<?php

namespace tests\RavenDB\Test\Querying\Linq\_DynamicQueriesWithStaticIndexesTest;

class Foo
{
    private ?string $someProperty = null;
    private ?Bar $bar = null;

    public function getSomeProperty(): ?string
    {
        return $this->someProperty;
    }

    public function setSomeProperty(?string $someProperty): void
    {
        $this->someProperty = $someProperty;
    }

    public function getBar(): ?Bar
    {
        return $this->bar;
    }

    public function setBar(?Bar $bar): void
    {
        $this->bar = $bar;
    }
}
