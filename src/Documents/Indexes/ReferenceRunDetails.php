<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReferenceRunDetails
{
    #[SerializedName("ReferenceAttempts")]
    private ?int $referenceAttempts = null;

    #[SerializedName("ReferenceSuccesses")]
    private ?int $referenceSuccesses = null;

    #[SerializedName("ReferenceErrors")]
    private ?int $referenceErrors = null;

    #[SerializedName("ProcessPrivateMemory")]
    private ?int $processPrivateMemory = null;

    #[SerializedName("ProcessWorkingSet")]
    private ?int $processWorkingSet = null;

    #[SerializedName("CurrentlyAllocated")]
    private ?int $currentlyAllocated = null;

    #[SerializedName("AllocationBudget")]
    private ?int $allocationBudget = null;

    #[SerializedName("BatchCompleteReason")]
    private ?string $batchCompleteReason = null;

    public function getReferenceAttempts(): ?int
    {
        return $this->referenceAttempts;
    }

    public function setReferenceAttempts(?int $referenceAttempts): void
    {
        $this->referenceAttempts = $referenceAttempts;
    }

    public function getReferenceSuccesses(): ?int
    {
        return $this->referenceSuccesses;
    }

    public function setReferenceSuccesses(?int $referenceSuccesses): void
    {
        $this->referenceSuccesses = $referenceSuccesses;
    }

    public function getReferenceErrors(): ?int
    {
        return $this->referenceErrors;
    }

    public function setReferenceErrors(?int $referenceErrors): void
    {
        $this->referenceErrors = $referenceErrors;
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

    public function getBatchCompleteReason(): ?string
    {
        return $this->batchCompleteReason;
    }

    public function setBatchCompleteReason(?string $batchCompleteReason): void
    {
        $this->batchCompleteReason = $batchCompleteReason;
    }
}
