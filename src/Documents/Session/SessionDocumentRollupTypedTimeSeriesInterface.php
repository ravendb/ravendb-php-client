<?php

namespace RavenDB\Documents\Session;

use DateTimeInterface;
use RavenDB\Type\Duration;
use Generator;
use DateTime;
use RavenDB\Constants\PhpClient;
use RavenDB\Documents\Session\TimeSeries\TypedTimeSeriesRollupEntryArray;

interface SessionDocumentRollupTypedTimeSeriesInterface extends
    SessionDocumentRollupTypedAppendTimeSeriesBaseInterface,
    SessionDocumentDeleteTimeSeriesBaseInterface
{
    function get(?DateTime $from = null, ?DateTime $to = null, int $start = 0, int $pageSize = PhpClient::INT_MAX_VALUE): ?TypedTimeSeriesRollupEntryArray;

    /**
     * Streams the time series entries of the provided range. The offset shifts the returned timestamps.
     *
     * @return Generator<TypedTimeSeriesRollupEntry>
     */
    public function stream(?DateTimeInterface $from = null, ?DateTimeInterface $to = null, ?Duration $offset = null): Generator;
}
