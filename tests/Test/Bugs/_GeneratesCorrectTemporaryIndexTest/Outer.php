<?php

namespace tests\RavenDB\Test\Bugs\_GeneratesCorrectTemporaryIndexTest;

class Outer
{
    private ?Inner $inner = null;

    public function getInner(): ?Inner
    {
        return $this->inner;
    }

    public function setInner(?Inner $inner): void
    {
        $this->inner = $inner;
    }
}
