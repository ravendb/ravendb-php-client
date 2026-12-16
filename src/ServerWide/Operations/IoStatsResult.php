<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class IoStatsResult
{
    #[SerializedName("IoReadOperations")]
    private ?float $ioReadOperations = null;

    #[SerializedName("IoWriteOperations")]
    private ?float $ioWriteOperations = null;

    #[SerializedName("ReadThroughputInKb")]
    private ?int $readThroughputInKb = null;

    #[SerializedName("WriteThroughputInKb")]
    private ?int $writeThroughputInKb = null;

    #[SerializedName("QueueLength")]
    private ?int $queueLength = null;

    public function getIoReadOperations(): ?float
    {
        return $this->ioReadOperations;
    }

    public function setIoReadOperations(?float $ioReadOperations): void
    {
        $this->ioReadOperations = $ioReadOperations;
    }

    public function getIoWriteOperations(): ?float
    {
        return $this->ioWriteOperations;
    }

    public function setIoWriteOperations(?float $ioWriteOperations): void
    {
        $this->ioWriteOperations = $ioWriteOperations;
    }

    public function getReadThroughputInKb(): ?int
    {
        return $this->readThroughputInKb;
    }

    public function setReadThroughputInKb(?int $readThroughputInKb): void
    {
        $this->readThroughputInKb = $readThroughputInKb;
    }

    public function getWriteThroughputInKb(): ?int
    {
        return $this->writeThroughputInKb;
    }

    public function setWriteThroughputInKb(?int $writeThroughputInKb): void
    {
        $this->writeThroughputInKb = $writeThroughputInKb;
    }

    public function getQueueLength(): ?int
    {
        return $this->queueLength;
    }

    public function setQueueLength(?int $queueLength): void
    {
        $this->queueLength = $queueLength;
    }
}
