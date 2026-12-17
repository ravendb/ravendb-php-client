<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13656Test;

class TestDoc
{
    private int $limit = 0;
    private int $offset = 0;

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function setLimit(int $limit): void
    {
        $this->limit = $limit;
    }

    public function getOffset(): int
    {
        return $this->offset;
    }

    public function setOffset(int $offset): void
    {
        $this->offset = $offset;
    }
}
