<?php

namespace RavenDB\Documents\Indexes;

use DateTimeInterface;
use RavenDB\Utils\Size;
use Symfony\Component\Serializer\Attribute\SerializedName;

class IndexingPerformanceBasicStats
{
    #[SerializedName("InputCount")]
    protected ?int $inputCount = null;

    #[SerializedName("FailedCount")]
    protected ?int $failedCount = null;

    #[SerializedName("OutputCount")]
    protected ?int $outputCount = null;

    #[SerializedName("SuccessCount")]
    protected ?int $successCount = null;

    #[SerializedName("Started")]
    protected ?DateTimeInterface $started = null;

    #[SerializedName("DurationInMs")]
    protected ?float $durationInMs = null;

    #[SerializedName("AllocatedManagedBytes")]
    protected ?Size $allocatedManagedBytes = null;

    #[SerializedName("AllocatedUnmanagedBytes")]
    protected ?Size $allocatedUnmanagedBytes = null;

    #[SerializedName("DocumentsSize")]
    protected ?Size $documentsSize = null;

    #[SerializedName("TombstoneDeleteSuccesses")]
    protected ?int $tombstoneDeleteSuccesses = null;

    public function getInputCount(): ?int
    {
        return $this->inputCount;
    }

    public function setInputCount(?int $inputCount): void
    {
        $this->inputCount = $inputCount;
    }

    public function getFailedCount(): ?int
    {
        return $this->failedCount;
    }

    public function setFailedCount(?int $failedCount): void
    {
        $this->failedCount = $failedCount;
    }

    public function getOutputCount(): ?int
    {
        return $this->outputCount;
    }

    public function setOutputCount(?int $outputCount): void
    {
        $this->outputCount = $outputCount;
    }

    public function getSuccessCount(): ?int
    {
        return $this->successCount;
    }

    public function setSuccessCount(?int $successCount): void
    {
        $this->successCount = $successCount;
    }

    public function getStarted(): ?DateTimeInterface
    {
        return $this->started;
    }

    public function setStarted(?DateTimeInterface $started): void
    {
        $this->started = $started;
    }

    public function getDurationInMs(): ?float
    {
        return $this->durationInMs;
    }

    public function setDurationInMs(?float $durationInMs): void
    {
        $this->durationInMs = $durationInMs;
    }

    public function getAllocatedManagedBytes(): ?Size
    {
        return $this->allocatedManagedBytes;
    }

    public function setAllocatedManagedBytes(?Size $allocatedManagedBytes): void
    {
        $this->allocatedManagedBytes = $allocatedManagedBytes;
    }

    public function getAllocatedUnmanagedBytes(): ?Size
    {
        return $this->allocatedUnmanagedBytes;
    }

    public function setAllocatedUnmanagedBytes(?Size $allocatedUnmanagedBytes): void
    {
        $this->allocatedUnmanagedBytes = $allocatedUnmanagedBytes;
    }

    public function getDocumentsSize(): ?Size
    {
        return $this->documentsSize;
    }

    public function setDocumentsSize(?Size $documentsSize): void
    {
        $this->documentsSize = $documentsSize;
    }

    public function getTombstoneDeleteSuccesses(): ?int
    {
        return $this->tombstoneDeleteSuccesses;
    }

    public function setTombstoneDeleteSuccesses(?int $tombstoneDeleteSuccesses): void
    {
        $this->tombstoneDeleteSuccesses = $tombstoneDeleteSuccesses;
    }
}
