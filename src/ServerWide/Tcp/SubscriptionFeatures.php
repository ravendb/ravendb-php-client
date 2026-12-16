<?php

namespace RavenDB\ServerWide\Tcp;

class SubscriptionFeatures
{
    private bool $baseLine = true;
    private bool $includes;
    private bool $counterIncludes;
    private bool $timeSeriesIncludes;

    public function __construct(bool $includes = false, bool $counterIncludes = false, bool $timeSeriesIncludes = false)
    {
        $this->includes = $includes;
        $this->counterIncludes = $counterIncludes;
        $this->timeSeriesIncludes = $timeSeriesIncludes;
    }

    public function isBaseLine(): bool
    {
        return $this->baseLine;
    }

    public function isIncludes(): bool
    {
        return $this->includes;
    }

    public function isCounterIncludes(): bool
    {
        return $this->counterIncludes;
    }

    public function isTimeSeriesIncludes(): bool
    {
        return $this->timeSeriesIncludes;
    }
}
