<?php

namespace RavenDB\Documents\BulkInsert;

use DateTimeInterface;

abstract class TimeSeriesBulkInsertBase
{
    private BulkInsertOperation $operation;
    private string $id;
    private string $name;
    private int $batchSize;
    private array $appends = [];
    private bool $closed = false;

    public function __construct(BulkInsertOperation $operation, string $id, string $name, int $batchSize)
    {
        $this->operation = $operation;
        $this->id = $id;
        $this->name = $name;
        $this->batchSize = $batchSize;
    }

    protected function appendInternal(DateTimeInterface $timestamp, array $values, ?string $tag): void
    {
        $this->operation->assertCanWrite();

        $entry = [intval($timestamp->format('Uv')), count($values)];
        foreach ($values as $value) {
            $entry[] = floatval($value ?? 0);
        }
        if ($tag !== null) {
            $entry[] = $tag;
        }
        $this->appends[] = $entry;

        if (count($this->appends) >= $this->batchSize) {
            $this->flush();
        }
    }

    public function close(): void
    {
        if ($this->closed) {
            return;
        }
        $this->closed = true;

        $this->flush();
        $this->operation->endTimeSeries();
    }

    private function flush(): void
    {
        if (empty($this->appends)) {
            return;
        }

        $appends = $this->appends;
        $this->appends = [];
        $this->operation->writeTimeSeriesAppends($this->id, $this->name, $appends);
    }
}
