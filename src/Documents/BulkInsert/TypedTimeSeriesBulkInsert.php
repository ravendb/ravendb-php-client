<?php

namespace RavenDB\Documents\BulkInsert;

use DateTimeInterface;
use RavenDB\Documents\Session\TimeSeries\TimeSeriesValuesHelper;
use RavenDB\Documents\Session\TimeSeries\TypedTimeSeriesEntry;

class TypedTimeSeriesBulkInsert extends TimeSeriesBulkInsertBase
{
    private string $className;

    public function __construct(BulkInsertOperation $operation, string $className, string $id, string $name, int $batchSize)
    {
        parent::__construct($operation, $id, $name, $batchSize);
        $this->className = $className;
    }

    public function append(DateTimeInterface|TypedTimeSeriesEntry $timestampOrEntry, ?object $value = null, ?string $tag = null): void
    {
        if ($timestampOrEntry instanceof TypedTimeSeriesEntry) {
            $this->append($timestampOrEntry->getTimestamp(), $timestampOrEntry->getValue(), $timestampOrEntry->getTag());
            return;
        }

        $this->appendInternal($timestampOrEntry, TimeSeriesValuesHelper::getValues($this->className, $value), $tag);
    }
}
