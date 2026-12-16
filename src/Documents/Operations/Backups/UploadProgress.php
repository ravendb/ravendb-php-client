<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class UploadProgress
{
    #[SerializedName("UploadType")]
    private ?UploadType $uploadType = null;

    #[SerializedName("UploadState")]
    private ?UploadState $uploadState = null;

    #[SerializedName("UploadedInBytes")]
    private int $uploadedInBytes = 0;

    #[SerializedName("TotalInBytes")]
    private int $totalInBytes = 0;

    #[SerializedName("BytesPutsPerSec")]
    private float $bytesPutsPerSec = 0.0;

    #[SerializedName("UploadTimeInMs")]
    private int $uploadTimeInMs = 0;

    public function getUploadType(): ?UploadType
    {
        return $this->uploadType;
    }

    public function setUploadType(?UploadType $uploadType): void
    {
        $this->uploadType = $uploadType;
    }

    public function getUploadState(): ?UploadState
    {
        return $this->uploadState;
    }

    public function setUploadState(?UploadState $uploadState): void
    {
        $this->uploadState = $uploadState;
    }

    public function getUploadedInBytes(): int
    {
        return $this->uploadedInBytes;
    }

    public function setUploadedInBytes(int $uploadedInBytes): void
    {
        $this->uploadedInBytes = $uploadedInBytes;
    }

    public function getTotalInBytes(): int
    {
        return $this->totalInBytes;
    }

    public function setTotalInBytes(int $totalInBytes): void
    {
        $this->totalInBytes = $totalInBytes;
    }

    public function getBytesPutsPerSec(): float
    {
        return $this->bytesPutsPerSec;
    }

    public function setBytesPutsPerSec(float $bytesPutsPerSec): void
    {
        $this->bytesPutsPerSec = $bytesPutsPerSec;
    }

    public function getUploadTimeInMs(): int
    {
        return $this->uploadTimeInMs;
    }

    public function setUploadTimeInMs(int $uploadTimeInMs): void
    {
        $this->uploadTimeInMs = $uploadTimeInMs;
    }
}
