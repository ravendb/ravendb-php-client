<?php

namespace RavenDB\Documents\Session\Loaders;

use RavenDB\Documents\Operations\TimeSeries\TimeSeriesRangeType;
use RavenDB\Primitives\TimeValue;

interface SubscriptionTimeSeriesIncludeBuilderInterface
{
    public function includeTimeSeries(string|array $names, TimeSeriesRangeType $type, TimeValue|int $timeOrCount): SubscriptionIncludeBuilderInterface;

    public function includeAllTimeSeries(TimeSeriesRangeType $type, TimeValue|int $timeOrCount): SubscriptionIncludeBuilderInterface;
}
