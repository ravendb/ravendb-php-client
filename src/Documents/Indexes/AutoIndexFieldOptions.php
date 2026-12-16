<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Documents\Indexes\Spatial\AutoSpatialOptions;
use RavenDB\Documents\Indexes\Vector\AutoVectorOptions;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AutoIndexFieldOptions
{
    #[SerializedName("Storage")]
    private ?FieldStorage $storage = null;
    #[SerializedName("Indexing")]
    private ?AutoFieldIndexing $indexing = null;
    #[SerializedName("Aggregation")]
    private ?AggregationOperation $aggregation = null;
    #[SerializedName("Spatial")]
    private ?AutoSpatialOptions $spatial = null;
    #[SerializedName("Vector")]
    private ?AutoVectorOptions $vector = null;
    #[SerializedName("GroupByArrayBehavior")]
    private ?GroupByArrayBehavior $groupByArrayBehavior = null;
    #[SerializedName("Suggestions")]
    private bool $suggestions = false;
    #[SerializedName("IsNameQuoted")]
    private bool $isNameQuoted = false;

    public function getStorage(): ?FieldStorage
    {
        return $this->storage;
    }

    public function setStorage(?FieldStorage $storage): void
    {
        $this->storage = $storage;
    }

    public function getIndexing(): ?AutoFieldIndexing
    {
        return $this->indexing;
    }

    public function setIndexing(?AutoFieldIndexing $indexing): void
    {
        $this->indexing = $indexing;
    }

    public function getAggregation(): ?AggregationOperation
    {
        return $this->aggregation;
    }

    public function setAggregation(?AggregationOperation $aggregation): void
    {
        $this->aggregation = $aggregation;
    }

    public function getSpatial(): ?AutoSpatialOptions
    {
        return $this->spatial;
    }

    public function setSpatial(?AutoSpatialOptions $spatial): void
    {
        $this->spatial = $spatial;
    }

    public function getVector(): ?AutoVectorOptions
    {
        return $this->vector;
    }

    public function setVector(?AutoVectorOptions $vector): void
    {
        $this->vector = $vector;
    }

    public function getGroupByArrayBehavior(): ?GroupByArrayBehavior
    {
        return $this->groupByArrayBehavior;
    }

    public function setGroupByArrayBehavior(?GroupByArrayBehavior $groupByArrayBehavior): void
    {
        $this->groupByArrayBehavior = $groupByArrayBehavior;
    }

    public function getSuggestions(): bool
    {
        return $this->suggestions;
    }

    public function setSuggestions(bool $suggestions): void
    {
        $this->suggestions = $suggestions;
    }

    #[Ignore]
    public function isNameQuoted(): bool
    {
        return $this->isNameQuoted;
    }

    public function setIsNameQuoted(bool $isNameQuoted): void
    {
        $this->isNameQuoted = $isNameQuoted;
    }
}
