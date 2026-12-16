<?php

namespace RavenDB\Documents\BulkInsert;

use DateTimeInterface;

class TimeSeriesBulkInsert extends TimeSeriesBulkInsertBase
{
    public function append(DateTimeInterface $timestamp, float|array $values, ?string $tag = null): void
    {
        $this->appendInternal($timestamp, is_array($values) ? $values : [$values], $tag);
    }
}
