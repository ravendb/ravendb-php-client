<?php

namespace tests\RavenDB\Test\Bugs\_GeneratesCorrectTemporaryIndexTest;

class Inner
{
    private bool $flag = false;

    public function isFlag(): bool
    {
        return $this->flag;
    }

    public function setFlag(bool $flag): void
    {
        $this->flag = $flag;
    }
}
