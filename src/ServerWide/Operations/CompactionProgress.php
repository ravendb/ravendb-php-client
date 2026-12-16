<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CompactionProgress extends CompactionProgressBase
{
    #[SerializedName("IndexesResults")]
    private ?CompactionProgressMap $indexesResults = null;

    public function getIndexesResults(): ?CompactionProgressMap
    {
        return $this->indexesResults;
    }

    public function setIndexesResults(?CompactionProgressMap $indexesResults): void
    {
        $this->indexesResults = $indexesResults;
    }
}
