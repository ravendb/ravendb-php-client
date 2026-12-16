<?php

namespace tests\RavenDB\Test\Querying\Lazy\_LazyQueriesTest;

class Item
{
    private ?float $position = null;

    public function getPosition(): ?float
    {
        return $this->position;
    }

    public function setPosition(?float $position): void
    {
        $this->position = $position;
    }
}
