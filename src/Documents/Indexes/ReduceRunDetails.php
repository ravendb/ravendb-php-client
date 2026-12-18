<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReduceRunDetails
{
    #[SerializedName("ProcessPrivateMemory")]
    private ?int $processPrivateMemory = null;

    #[SerializedName("ProcessWorkingSet")]
    private ?int $processWorkingSet = null;

    #[SerializedName("CurrentlyAllocated")]
    private ?int $currentlyAllocated = null;

    #[SerializedName("ReduceAttempts")]
    private ?int $reduceAttempts = null;

    #[SerializedName("ReduceSuccesses")]
    private ?int $reduceSuccesses = null;

    #[SerializedName("ReduceErrors")]
    private ?int $reduceErrors = null;

    #[SerializedName("TreesReduceDetails")]
    private ?TreesReduceDetails $treesReduceDetails = null;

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

    public function getReduceAttempts(): ?int
    {
        return $this->reduceAttempts;
    }

    public function setReduceAttempts(?int $reduceAttempts): void
    {
        $this->reduceAttempts = $reduceAttempts;
    }

    public function getReduceSuccesses(): ?int
    {
        return $this->reduceSuccesses;
    }

    public function setReduceSuccesses(?int $reduceSuccesses): void
    {
        $this->reduceSuccesses = $reduceSuccesses;
    }

    public function getReduceErrors(): ?int
    {
        return $this->reduceErrors;
    }

    public function setReduceErrors(?int $reduceErrors): void
    {
        $this->reduceErrors = $reduceErrors;
    }

    public function getTreesReduceDetails(): ?TreesReduceDetails
    {
        return $this->treesReduceDetails;
    }

    public function setTreesReduceDetails(?TreesReduceDetails $treesReduceDetails): void
    {
        $this->treesReduceDetails = $treesReduceDetails;
    }
}
