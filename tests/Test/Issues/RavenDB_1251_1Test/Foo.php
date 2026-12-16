<?php

namespace tests\RavenDB\Test\Issues\RavenDB_1251_1Test;

use RavenDB\Type\Duration;

class Foo
{
    private ?Duration $bar = null;

    public function getBar(): ?Duration
    {
        return $this->bar;
    }

    public function setBar(?Duration $bar): void
    {
        $this->bar = $bar;
    }
}
