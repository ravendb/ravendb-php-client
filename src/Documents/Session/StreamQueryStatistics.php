<?php

namespace RavenDB\Documents\Session;

use DateTimeInterface;

class StreamQueryStatistics
{
    private ?string $indexName = null;
    private bool $stale = false;
    private ?DateTimeInterface $indexTimestamp = null;
    private int $totalResults = 0;
    private int $resultEtag = 0;

    public function getIndexName(): ?string
    {
        return $this->indexName;
    }

    public function setIndexName(?string $indexName): void
    {
        $this->indexName = $indexName;
    }

    public function isStale(): bool
    {
        return $this->stale;
    }

    public function setStale(bool $stale): void
    {
        $this->stale = $stale;
    }

    public function getIndexTimestamp(): ?DateTimeInterface
    {
        return $this->indexTimestamp;
    }

    public function setIndexTimestamp(?DateTimeInterface $indexTimestamp): void
    {
        $this->indexTimestamp = $indexTimestamp;
    }

    public function getTotalResults(): int
    {
        return $this->totalResults;
    }

    public function setTotalResults(int $totalResults): void
    {
        $this->totalResults = $totalResults;
    }

    public function getResultEtag(): int
    {
        return $this->resultEtag;
    }

    public function setResultEtag(int $resultEtag): void
    {
        $this->resultEtag = $resultEtag;
    }
}
