<?php

namespace tests\RavenDB\Test\Bugs\_RangeQueriesTest;

class WithLong
{
    private ?int $sequence = null;

    public function getSequence(): ?int
    {
        return $this->sequence;
    }

    public function setSequence(?int $sequence): void
    {
        $this->sequence = $sequence;
    }
}
