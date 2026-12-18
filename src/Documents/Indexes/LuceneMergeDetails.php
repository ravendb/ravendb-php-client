<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class LuceneMergeDetails
{
    #[SerializedName("TotalMergesCount")]
    private ?int $totalMergesCount = null;

    #[SerializedName("ExecutedMergesCount")]
    private ?int $executedMergesCount = null;

    #[SerializedName("MergedFilesCount")]
    private ?int $mergedFilesCount = null;

    #[SerializedName("MergedDocumentsCount")]
    private ?int $mergedDocumentsCount = null;

    public function getTotalMergesCount(): ?int
    {
        return $this->totalMergesCount;
    }

    public function setTotalMergesCount(?int $totalMergesCount): void
    {
        $this->totalMergesCount = $totalMergesCount;
    }

    public function getExecutedMergesCount(): ?int
    {
        return $this->executedMergesCount;
    }

    public function setExecutedMergesCount(?int $executedMergesCount): void
    {
        $this->executedMergesCount = $executedMergesCount;
    }

    public function getMergedFilesCount(): ?int
    {
        return $this->mergedFilesCount;
    }

    public function setMergedFilesCount(?int $mergedFilesCount): void
    {
        $this->mergedFilesCount = $mergedFilesCount;
    }

    public function getMergedDocumentsCount(): ?int
    {
        return $this->mergedDocumentsCount;
    }

    public function setMergedDocumentsCount(?int $mergedDocumentsCount): void
    {
        $this->mergedDocumentsCount = $mergedDocumentsCount;
    }
}
