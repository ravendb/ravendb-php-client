<?php

namespace tests\RavenDB\Test\Querying\Facets\_FromUserTest;

class SampleDataResult
{
    private ?string $name = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}
