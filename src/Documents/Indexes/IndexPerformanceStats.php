<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IndexPerformanceStats
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Performance")]
    private ?IndexingPerformanceStatsArray $performance = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getPerformance(): ?IndexingPerformanceStatsArray
    {
        return $this->performance;
    }

    public function setPerformance(?IndexingPerformanceStatsArray $performance): void
    {
        $this->performance = $performance;
    }
}
