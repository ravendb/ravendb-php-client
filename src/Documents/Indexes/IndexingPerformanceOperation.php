<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IndexingPerformanceOperation
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("DurationInMs")]
    private ?float $durationInMs = null;

    #[SerializedName("ReduceDetails")]
    private ?ReduceRunDetails $reduceDetails = null;

    #[SerializedName("MapDetails")]
    private ?MapRunDetails $mapDetails = null;

    #[SerializedName("CleanupDetails")]
    private ?CleanupRunDetails $cleanupDetails = null;

    #[SerializedName("LuceneMergeDetails")]
    private ?LuceneMergeDetails $luceneMergeDetails = null;

    #[SerializedName("CommitDetails")]
    private ?StorageCommitDetails $commitDetails = null;

    #[SerializedName("Operations")]
    private ?IndexingPerformanceOperationArray $operations = null;

    #[SerializedName("ReferenceDetails")]
    private ?ReferenceRunDetails $referenceDetails = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getDurationInMs(): ?float
    {
        return $this->durationInMs;
    }

    public function setDurationInMs(?float $durationInMs): void
    {
        $this->durationInMs = $durationInMs;
    }

    public function getReduceDetails(): ?ReduceRunDetails
    {
        return $this->reduceDetails;
    }

    public function setReduceDetails(?ReduceRunDetails $reduceDetails): void
    {
        $this->reduceDetails = $reduceDetails;
    }

    public function getMapDetails(): ?MapRunDetails
    {
        return $this->mapDetails;
    }

    public function setMapDetails(?MapRunDetails $mapDetails): void
    {
        $this->mapDetails = $mapDetails;
    }

    public function getCleanupDetails(): ?CleanupRunDetails
    {
        return $this->cleanupDetails;
    }

    public function setCleanupDetails(?CleanupRunDetails $cleanupDetails): void
    {
        $this->cleanupDetails = $cleanupDetails;
    }

    public function getLuceneMergeDetails(): ?LuceneMergeDetails
    {
        return $this->luceneMergeDetails;
    }

    public function setLuceneMergeDetails(?LuceneMergeDetails $luceneMergeDetails): void
    {
        $this->luceneMergeDetails = $luceneMergeDetails;
    }

    public function getCommitDetails(): ?StorageCommitDetails
    {
        return $this->commitDetails;
    }

    public function setCommitDetails(?StorageCommitDetails $commitDetails): void
    {
        $this->commitDetails = $commitDetails;
    }

    public function getOperations(): ?IndexingPerformanceOperationArray
    {
        return $this->operations;
    }

    public function setOperations(?IndexingPerformanceOperationArray $operations): void
    {
        $this->operations = $operations;
    }

    public function getReferenceDetails(): ?ReferenceRunDetails
    {
        return $this->referenceDetails;
    }

    public function setReferenceDetails(?ReferenceRunDetails $referenceDetails): void
    {
        $this->referenceDetails = $referenceDetails;
    }
}
