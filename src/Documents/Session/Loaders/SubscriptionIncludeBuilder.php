<?php

namespace RavenDB\Documents\Session\Loaders;

use RavenDB\Constants\TimeSeries;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesRangeType;
use RavenDB\Primitives\TimeValue;

class SubscriptionIncludeBuilder extends IncludeBuilderBase implements SubscriptionIncludeBuilderInterface
{
    public function includeDocuments(string $path): SubscriptionIncludeBuilderInterface
    {
        $this->_includeDocuments($path);
        return $this;
    }

    public function includeCounter(string $name): SubscriptionIncludeBuilderInterface
    {
        $this->_includeCounter("", $name);
        return $this;
    }

    public function includeCounters(array $names): SubscriptionIncludeBuilderInterface
    {
        $this->_includeCounters("", $names);
        return $this;
    }

    public function includeAllCounters(): SubscriptionIncludeBuilderInterface
    {
        $this->_includeAllCounters("");
        return $this;
    }

    public function includeTimeSeries(string|array $names, TimeSeriesRangeType $type, TimeValue|int $timeOrCount): SubscriptionIncludeBuilderInterface
    {
        if (is_string($names)) {
            if (is_int($timeOrCount)) {
                $this->_includeTimeSeriesByRangeTypeAndCount("", $names, $type, $timeOrCount);
            } else {
                $this->_includeTimeSeriesByRangeTypeAndTime("", $names, $type, $timeOrCount);
            }
        } elseif (is_int($timeOrCount)) {
            $this->_includeArrayOfTimeSeriesByRangeTypeAndCount($names, $type, $timeOrCount);
        } else {
            $this->_includeArrayOfTimeSeriesByRangeTypeAndTime($names, $type, $timeOrCount);
        }

        return $this;
    }

    public function includeAllTimeSeries(TimeSeriesRangeType $type, TimeValue|int $timeOrCount): SubscriptionIncludeBuilderInterface
    {
        return $this->includeTimeSeries(TimeSeries::ALL, $type, $timeOrCount);
    }
}
