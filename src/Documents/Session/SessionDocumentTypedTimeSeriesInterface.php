<?php

namespace RavenDB\Documents\Session;

use RavenDB\Type\Duration;
use Generator;
use DateTimeInterface;
use RavenDB\Documents\Session\TimeSeries\TypedTimeSeriesEntryArray;

/**
 * @template T
 */
interface SessionDocumentTypedTimeSeriesInterface extends
    SessionDocumentTypedAppendTimeSeriesBaseInterface,
    SessionDocumentDeleteTimeSeriesBaseInterface
{
    /**
     * Return the time series values for the provided range
     *
     * @param DateTimeInterface|null $from
     * @param DateTimeInterface|null $to
     * @param int $start
     * @param int $pageSize
     * @return TypedTimeSeriesEntryArray|null
     */
    public function get(?DateTimeInterface $from = null, ?DateTimeInterface $to = null, int $start = 0, int $pageSize = PHP_INT_MAX): ?TypedTimeSeriesEntryArray;

    /**
     * Streams the time series entries of the provided range. The offset shifts the returned timestamps.
     *
     * @return Generator<TypedTimeSeriesEntry>
     */
    public function stream(?DateTimeInterface $from = null, ?DateTimeInterface $to = null, ?Duration $offset = null): Generator;
}
