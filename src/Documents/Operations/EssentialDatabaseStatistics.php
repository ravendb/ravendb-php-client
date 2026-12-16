<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Http\ResultInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class EssentialDatabaseStatistics implements ResultInterface
{
    #[SerializedName("CountOfIndexes")]
    private ?int $countOfIndexes = null;

    #[SerializedName("CountOfDocuments")]
    private ?int $countOfDocuments = null;

    #[SerializedName("CountOfRevisionDocuments")]
    private ?int $countOfRevisionDocuments = null;

    #[SerializedName("CountOfDocumentsConflicts")]
    private ?int $countOfDocumentsConflicts = null;

    #[SerializedName("CountOfTombstones")]
    private ?int $countOfTombstones = null;

    #[SerializedName("CountOfConflicts")]
    private ?int $countOfConflicts = null;

    #[SerializedName("CountOfAttachments")]
    private ?int $countOfAttachments = null;

    #[SerializedName("CountOfCounterEntries")]
    private ?int $countOfCounterEntries = null;

    #[SerializedName("CountOfTimeSeriesSegments")]
    private ?int $countOfTimeSeriesSegments = null;

    #[SerializedName("Indexes")]
    private ?EssentialIndexInformationArray $indexes = null;

    public function getCountOfIndexes(): ?int
    {
        return $this->countOfIndexes;
    }

    public function setCountOfIndexes(?int $countOfIndexes): void
    {
        $this->countOfIndexes = $countOfIndexes;
    }

    public function getCountOfDocuments(): ?int
    {
        return $this->countOfDocuments;
    }

    public function setCountOfDocuments(?int $countOfDocuments): void
    {
        $this->countOfDocuments = $countOfDocuments;
    }

    public function getCountOfRevisionDocuments(): ?int
    {
        return $this->countOfRevisionDocuments;
    }

    public function setCountOfRevisionDocuments(?int $countOfRevisionDocuments): void
    {
        $this->countOfRevisionDocuments = $countOfRevisionDocuments;
    }

    public function getCountOfDocumentsConflicts(): ?int
    {
        return $this->countOfDocumentsConflicts;
    }

    public function setCountOfDocumentsConflicts(?int $countOfDocumentsConflicts): void
    {
        $this->countOfDocumentsConflicts = $countOfDocumentsConflicts;
    }

    public function getCountOfTombstones(): ?int
    {
        return $this->countOfTombstones;
    }

    public function setCountOfTombstones(?int $countOfTombstones): void
    {
        $this->countOfTombstones = $countOfTombstones;
    }

    public function getCountOfConflicts(): ?int
    {
        return $this->countOfConflicts;
    }

    public function setCountOfConflicts(?int $countOfConflicts): void
    {
        $this->countOfConflicts = $countOfConflicts;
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

    public function getIndexes(): ?EssentialIndexInformationArray
    {
        return $this->indexes;
    }

    public function setIndexes(?EssentialIndexInformationArray $indexes): void
    {
        $this->indexes = $indexes;
    }
}
