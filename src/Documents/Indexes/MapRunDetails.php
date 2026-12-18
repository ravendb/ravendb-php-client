<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class MapRunDetails
{
    #[SerializedName("BatchCompleteReason")]
    private ?string $batchCompleteReason = null;

    #[SerializedName("ProcessPrivateMemory")]
    private ?int $processPrivateMemory = null;

    #[SerializedName("ProcessWorkingSet")]
    private ?int $processWorkingSet = null;

    #[SerializedName("CurrentlyAllocated")]
    private ?int $currentlyAllocated = null;

    #[SerializedName("AllocationBudget")]
    private ?int $allocationBudget = null;

    public function getBatchCompleteReason(): ?string
    {
        return $this->batchCompleteReason;
    }

    public function setBatchCompleteReason(?string $batchCompleteReason): void
    {
        $this->batchCompleteReason = $batchCompleteReason;
    }

    public function getProcessPrivateMemory(): ?int
    {
        return $this->processPrivateMemory;
    }

    public function setProcessPrivateMemory(?int $processPrivateMemory): void
    {
        $this->processPrivateMemory = $processPrivateMemory;
    }

    public function getProcessWorkingSet(): ?int
    {
        return $this->processWorkingSet;
    }

    public function setProcessWorkingSet(?int $processWorkingSet): void
    {
        $this->processWorkingSet = $processWorkingSet;
    }

    public function getCurrentlyAllocated(): ?int
    {
        return $this->currentlyAllocated;
    }

    public function setCurrentlyAllocated(?int $currentlyAllocated): void
    {
        $this->currentlyAllocated = $currentlyAllocated;
    }

    public function getAllocationBudget(): ?int
    {
        return $this->allocationBudget;
    }

    public function setAllocationBudget(?int $allocationBudget): void
    {
        $this->allocationBudget = $allocationBudget;
    }
}
