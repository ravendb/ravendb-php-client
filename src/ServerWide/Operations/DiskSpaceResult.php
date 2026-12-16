<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DiskSpaceResult
{
    #[SerializedName("DriveName")]
    private ?string $driveName = null;

    #[SerializedName("VolumeLabel")]
    private ?string $volumeLabel = null;

    #[SerializedName("TotalFreeSpaceInBytes")]
    private ?int $totalFreeSpaceInBytes = null;

    #[SerializedName("TotalSizeInBytes")]
    private ?int $totalSizeInBytes = null;

    public function getDriveName(): ?string
    {
        return $this->driveName;
    }

    public function setDriveName(?string $driveName): void
    {
        $this->driveName = $driveName;
    }

    public function getVolumeLabel(): ?string
    {
        return $this->volumeLabel;
    }

    public function setVolumeLabel(?string $volumeLabel): void
    {
        $this->volumeLabel = $volumeLabel;
    }

    public function getTotalFreeSpaceInBytes(): ?int
    {
        return $this->totalFreeSpaceInBytes;
    }

    public function setTotalFreeSpaceInBytes(?int $totalFreeSpaceInBytes): void
    {
        $this->totalFreeSpaceInBytes = $totalFreeSpaceInBytes;
    }

    public function getTotalSizeInBytes(): ?int
    {
        return $this->totalSizeInBytes;
    }

    public function setTotalSizeInBytes(?int $totalSizeInBytes): void
    {
        $this->totalSizeInBytes = $totalSizeInBytes;
    }
}
