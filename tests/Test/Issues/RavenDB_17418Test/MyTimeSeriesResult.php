<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17418Test;

class MyTimeSeriesResult
{
    private int $count = 0;
    private ?array $results = null;

    public function getCount(): int
    {
        return $this->count;
    }

    public function setCount(int $count): void
    {
        $this->count = $count;
    }

    public function getResults(): ?array
    {
        return $this->results;
    }

    public function setResults(?array $results): void
    {
        $this->results = $results;
    }
}
