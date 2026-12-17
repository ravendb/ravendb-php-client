<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13656Test;

class LimitProjection
{
    private int $limit = 0;

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function setLimit(int $limit): void
    {
        $this->limit = $limit;
    }
}
