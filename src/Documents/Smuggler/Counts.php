<?php

namespace RavenDB\Documents\Smuggler;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class Counts
{
    #[SerializedName('StartTime')]
    private ?DateTimeInterface $startTime = null;
    #[SerializedName('Processed')]
    private ?bool $processed = null;
    #[SerializedName('ReadCount')]
    private ?int $readCount = null;
    #[SerializedName('Skipped')]
    private ?bool $skipped = null;
    #[SerializedName('ErroredCount')]
    private ?int $erroredCount = null;
    #[SerializedName('SizeInBytes')]
    private ?int $sizeInBytes = null;

    public function getStartTime(): ?DateTimeInterface
    {
        return $this->startTime;
    }

    public function setStartTime(?DateTimeInterface $startTime): void
    {
        $this->startTime = $startTime;
    }

    public function isProcessed(): ?bool
    {
        return $this->processed;
    }

    public function setProcessed(?bool $processed): void
    {
        $this->processed = $processed;
    }

    public function getReadCount(): ?int
    {
        return $this->readCount;
    }

    public function setReadCount(?int $readCount): void
    {
        $this->readCount = $readCount;
    }

    public function isSkipped(): ?bool
    {
        return $this->skipped;
    }

    public function setSkipped(?bool $skipped): void
    {
        $this->skipped = $skipped;
    }

    public function getErroredCount(): ?int
    {
        return $this->erroredCount;
    }

    public function setErroredCount(?int $erroredCount): void
    {
        $this->erroredCount = $erroredCount;
    }

    public function getSizeInBytes(): ?int
    {
        return $this->sizeInBytes;
    }

    public function setSizeInBytes(?int $sizeInBytes): void
    {
        $this->sizeInBytes = $sizeInBytes;
    }
}
