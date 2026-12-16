<?php

namespace RavenDB\Documents\Operations;

class DetailedCollectionStatistics
{
    private ?int $countOfDocuments = null;
    private ?int $countOfConflicts = null;
    private ?CollectionDetailsArray $collections = null;
    private ?int $countOfRevisionDocuments = null;
    private ?int $countOfTombstones = null;
    private ?int $countOfTimeSeriesDeletedRanges = null;
    private ?int $countOfDocumentsConflicts = null;
    private ?int $countOfAttachments = null;
    private ?int $countOfCounterEntries = null;
    private ?int $countOfTimeSeriesSegments = null;

    public function getCountOfDocuments(): ?int
    {
        return $this->countOfDocuments;
    }

    public function setCountOfDocuments(?int $countOfDocuments): void
    {
        $this->countOfDocuments = $countOfDocuments;
    }

    public function getCountOfConflicts(): ?int
    {
        return $this->countOfConflicts;
    }

    public function setCountOfConflicts(?int $countOfConflicts): void
    {
        $this->countOfConflicts = $countOfConflicts;
    }

    public function getCollections(): ?CollectionDetailsArray
    {
        return $this->collections;
    }

    public function setCollections(null|CollectionDetailsArray|array $collections): void
    {
        if (is_array($collections)) {
            $collections = CollectionDetailsArray::fromArray($collections);
        }
        $this->collections = $collections;
    }

    public function getCountOfRevisionDocuments(): ?int
    {
        return $this->countOfRevisionDocuments;
    }

    public function setCountOfRevisionDocuments(?int $countOfRevisionDocuments): void
    {
        $this->countOfRevisionDocuments = $countOfRevisionDocuments;
    }

    public function getCountOfTombstones(): ?int
    {
        return $this->countOfTombstones;
    }

    public function setCountOfTombstones(?int $countOfTombstones): void
    {
        $this->countOfTombstones = $countOfTombstones;
    }

    public function getCountOfTimeSeriesDeletedRanges(): ?int
    {
        return $this->countOfTimeSeriesDeletedRanges;
    }

    public function setCountOfTimeSeriesDeletedRanges(?int $countOfTimeSeriesDeletedRanges): void
    {
        $this->countOfTimeSeriesDeletedRanges = $countOfTimeSeriesDeletedRanges;
    }

    public function getCountOfDocumentsConflicts(): ?int
    {
        return $this->countOfDocumentsConflicts;
    }

    public function setCountOfDocumentsConflicts(?int $countOfDocumentsConflicts): void
    {
        $this->countOfDocumentsConflicts = $countOfDocumentsConflicts;
    }

    public function getCountOfAttachments(): ?int
    {
        return $this->countOfAttachments;
    }

    public function setCountOfAttachments(?int $countOfAttachments): void
    {
        $this->countOfAttachments = $countOfAttachments;
    }

    public function getCountOfCounterEntries(): ?int
    {
        return $this->countOfCounterEntries;
    }

    public function setCountOfCounterEntries(?int $countOfCounterEntries): void
    {
        $this->countOfCounterEntries = $countOfCounterEntries;
    }

    public function getCountOfTimeSeriesSegments(): ?int
    {
        return $this->countOfTimeSeriesSegments;
    }

    public function setCountOfTimeSeriesSegments(?int $countOfTimeSeriesSegments): void
    {
        $this->countOfTimeSeriesSegments = $countOfTimeSeriesSegments;
    }
}
