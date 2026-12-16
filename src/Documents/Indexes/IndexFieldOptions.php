<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Documents\Indexes\Spatial\SpatialOptions;
use RavenDB\Documents\Indexes\Vector\VectorOptions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IndexFieldOptions
{
    #[SerializedName("Storage")]
    private ?FieldStorage $storage = null;

    #[SerializedName("Indexing")]
    private ?FieldIndexing $indexing = null;

    #[SerializedName("TermVector")]
    private ?FieldTermVector $termVector = null;

    #[SerializedName("Spatial")]
    private ?SpatialOptions $spatial = null;

    #[SerializedName("Vector")]
    private ?VectorOptions $vector = null;

    #[SerializedName("Analyzer")]
    private ?string $analyzer = null;

    #[SerializedName("Suggestions")]
    private ?bool $suggestions = null;

    public function getStorage(): ?FieldStorage
    {
        return $this->storage;
    }

    public function setStorage(?FieldStorage $storage): void
    {
        $this->storage = $storage;
    }

    public function getIndexing(): ?FieldIndexing
    {
        return $this->indexing;
    }

    public function setIndexing(?FieldIndexing $indexing): void
    {
        $this->indexing = $indexing;
    }

    public function getTermVector(): ?FieldTermVector
    {
        return $this->termVector;
    }

    public function setTermVector(?FieldTermVector $termVector): void
    {
        $this->termVector = $termVector;
    }

    public function getSpatial(): ?SpatialOptions
    {
        return $this->spatial;
    }

    public function setSpatial(?SpatialOptions $spatial): void
    {
        $this->spatial = $spatial;
    }

    public function getAnalyzer(): ?string
    {
        return $this->analyzer;
    }

    public function setAnalyzer(?string $analyzer): void
    {
        $this->analyzer = $analyzer;
    }

    public function isSuggestions(): ?bool
    {
        return $this->suggestions;
    }

    public function setSuggestions(?bool $suggestions): void
    {
        $this->suggestions = $suggestions;
    }

    public function getVector(): ?VectorOptions
    {
        return $this->vector;
    }

    public function setVector(?VectorOptions $vector): void
    {
        $this->vector = $vector;
    }

    public function equals(?IndexFieldOptions $other): bool
    {
        if ($other === null) {
            return false;
        }

        return $this->storage == $other->storage
            && $this->indexing == $other->indexing
            && $this->termVector == $other->termVector
            && $this->spatial == $other->spatial
            && strcasecmp($this->analyzer ?? '', $other->analyzer ?? '') == 0
            && ($this->analyzer === null) == ($other->analyzer === null)
            && $this->suggestions == $other->suggestions
            && $this->vector == $other->vector;
    }
}
