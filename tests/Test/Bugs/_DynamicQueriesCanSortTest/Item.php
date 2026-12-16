<?php

namespace tests\RavenDB\Test\Bugs\_DynamicQueriesCanSortTest;

class Item
{
    private ?int $value = null;

    public function getValue(): ?int
    {
        return $this->value;
    }

    public function setValue(?int $value): void
    {
        $this->value = $value;
    }
}
