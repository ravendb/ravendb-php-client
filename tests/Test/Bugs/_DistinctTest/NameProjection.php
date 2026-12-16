<?php

namespace tests\RavenDB\Test\Bugs\_DistinctTest;

class NameProjection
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
