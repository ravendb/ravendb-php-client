<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Utils\Size;

class CollectionDetails
{
    private ?string $name = null;
    private ?int $countOfDocuments = null;
    private ?Size $size = null;
    private ?Size $documentsSize = null;
    private ?Size $tombstonesSize = null;
    private ?Size $revisionsSize = null;
    private ?int $countOfTombstones = null;
    private ?int $countOfRevisions = null;
    private ?int $countOfTimeSeriesDeletedRanges = null;
    private ?int $countOfCounterEntries = null;
    private ?int $countOfTimeSeriesSegments = null;
    private ?Size $timeSeriesSegmentsSize = null;
    private ?Size $timeSeriesDeletedRangesSize = null;
    private ?Size $counterEntriesSize = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getCountOfDocuments(): ?int
    {
        return $this->countOfDocuments;
    }

    public function setCountOfDocuments(?int $countOfDocuments): void
    {
        $this->countOfDocuments = $countOfDocuments;
    }

    public function getSize(): ?Size
    {
        return $this->size;
    }

    public function setSize(?Size $size): void
    {
        $this->size = $size;
    }

    public function getDocumentsSize(): ?Size
    {
        return $this->documentsSize;
    }

    public function setDocumentsSize(?Size $documentsSize): void
    {
        $this->documentsSize = $documentsSize;
    }

    public function getTombstonesSize(): ?Size
    {
        return $this->tombstonesSize;
    }

    public function setTombstonesSize(?Size $tombstonesSize): void
    {
        $this->tombstonesSize = $tombstonesSize;
    }

    public function getRevisionsSize(): ?Size
    {
        return $this->revisionsSize;
    }

    public function setRevisionsSize(?Size $revisionsSize): void
    {
        $this->revisionsSize = $revisionsSize;
    }

    public function getCountOfTombstones(): ?int
    {
        return $this->countOfTombstones;
    }

    public function setCountOfTombstones(?int $countOfTombstones): void
    {
        $this->countOfTombstones = $countOfTombstones;
    }

    public function getCountOfRevisions(): ?int
    {
        return $this->countOfRevisions;
    }

    public function setCountOfRevisions(?int $countOfRevisions): void
    {
        $this->countOfRevisions = $countOfRevisions;
    }

    public function getCountOfTimeSeriesDeletedRanges(): ?int
    {
        return $this->countOfTimeSeriesDeletedRanges;
    }

    public function setCountOfTimeSeriesDeletedRanges(?int $countOfTimeSeriesDeletedRanges): void
    {
        $this->countOfTimeSeriesDeletedRanges = $countOfTimeSeriesDeletedRanges;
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

    public function getTimeSeriesSegmentsSize(): ?Size
    {
        return $this->timeSeriesSegmentsSize;
    }

    public function setTimeSeriesSegmentsSize(?Size $timeSeriesSegmentsSize): void
    {
        $this->timeSeriesSegmentsSize = $timeSeriesSegmentsSize;
    }

    public function getTimeSeriesDeletedRangesSize(): ?Size
    {
        return $this->timeSeriesDeletedRangesSize;
    }

    public function setTimeSeriesDeletedRangesSize(?Size $timeSeriesDeletedRangesSize): void
    {
        $this->timeSeriesDeletedRangesSize = $timeSeriesDeletedRangesSize;
    }

    public function getCounterEntriesSize(): ?Size
    {
        return $this->counterEntriesSize;
    }

    public function setCounterEntriesSize(?Size $counterEntriesSize): void
    {
        $this->counterEntriesSize = $counterEntriesSize;
    }
}
