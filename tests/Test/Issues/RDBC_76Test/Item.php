<?php

namespace tests\RavenDB\Test\Issues\RDBC_76Test;

class Item
{
    private int $value = 0;
    private array $names = [];

    public function getValue(): int
    {
        return $this->value;
    }

    public function setValue(int $value): void
    {
        $this->value = $value;
    }

    public function getNames(): array
    {
        return $this->names;
    }

    public function setNames(array $names): void
    {
        $this->names = $names;
    }
}
