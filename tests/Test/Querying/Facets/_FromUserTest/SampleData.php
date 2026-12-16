<?php

namespace tests\RavenDB\Test\Querying\Facets\_FromUserTest;

class SampleData
{
    private ?string $name = null;
    private ?int $tag = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getTag(): ?int
    {
        return $this->tag;
    }

    public function setTag(?int $tag): void
    {
        $this->tag = $tag;
    }
}
