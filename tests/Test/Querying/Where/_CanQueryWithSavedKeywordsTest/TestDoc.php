<?php

namespace tests\RavenDB\Test\Querying\Where\_CanQueryWithSavedKeywordsTest;

class TestDoc
{
    private ?string $someProperty = null;

    public function __construct(?string $someProperty = null)
    {
        $this->someProperty = $someProperty;
    }

    public function getSomeProperty(): ?string
    {
        return $this->someProperty;
    }

    public function setSomeProperty(?string $someProperty): void
    {
        $this->someProperty = $someProperty;
    }
}
