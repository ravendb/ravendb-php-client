<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21589Test;

class Number
{
    private int $value = 0;

    public function getValue(): int
    {
        return $this->value;
    }

    public function setValue(int $value): void
    {
        $this->value = $value;
    }
}
