<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3543Test;

class Status
{
    private int $value = 0;

    public function __construct(int $value = 0)
    {
        $this->value = $value;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function setValue(int $value): void
    {
        $this->value = $value;
    }
}
