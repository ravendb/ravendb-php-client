<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13656Test;

class OffsetProjection
{
    private int $offset = 0;

    public function getOffset(): int
    {
        return $this->offset;
    }

    public function setOffset(int $offset): void
    {
        $this->offset = $offset;
    }
}
