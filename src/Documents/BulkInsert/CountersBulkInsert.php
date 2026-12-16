<?php

namespace RavenDB\Documents\BulkInsert;

class CountersBulkInsert
{
    private BulkInsertOperation $operation;
    private string $id;

    public function __construct(BulkInsertOperation $operation, string $id)
    {
        $this->operation = $operation;
        $this->id = $id;
    }

    public function increment(string $name, int $delta = 1): void
    {
        $this->operation->incrementCounter($this->id, $name, $delta);
    }
}
