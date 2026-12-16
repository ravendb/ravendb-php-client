<?php

namespace RavenDB\Documents\Queries\Timings;

use RavenDB\Documents\Queries\QueryResult;
use Symfony\Component\Serializer\Attribute\SerializedName;

class QueryTimings
{
    private int $durationInMs = 0;
    private ?QueryTimingsArray $timings = null;

    #[SerializedName("QueryPlan")]
    private ?QueryInspectionNode $queryPlan = null;

    public function __construct()
    {
        $this->timings = new QueryTimingsArray();
    }

    public function getDurationInMs(): int
    {
        return $this->durationInMs;
    }

    public function setDurationInMs(int $durationInMs): void
    {
        $this->durationInMs = $durationInMs;
    }

    public function getTimings(): ?QueryTimingsArray
    {
        return $this->timings;
    }

    public function setTimings(?QueryTimingsArray $timings): void
    {
        $this->timings = $timings;
    }

    public function getQueryPlan(): ?QueryInspectionNode
    {
        return $this->queryPlan;
    }

    public function setQueryPlan(?QueryInspectionNode $queryPlan): void
    {
        $this->queryPlan = $queryPlan;
    }

    public function update(QueryResult $queryResult): void
    {
        $this->durationInMs = 0;
        $this->timings = null;
        $this->queryPlan = null;

        if ($queryResult->getTimings() == null) {
            return;
        }

        $this->durationInMs = $queryResult->getTimings()->getDurationInMs();
        $this->timings = $queryResult->getTimings()->getTimings();
        $this->queryPlan = $queryResult->getTimings()->getQueryPlan();
    }
}
