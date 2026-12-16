<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17551Test;

class Item
{
    private int $i = 0;

    public function getI(): int
    {
        return $this->i;
    }

    public function setI(int $i): void
    {
        $this->i = $i;
    }
}
