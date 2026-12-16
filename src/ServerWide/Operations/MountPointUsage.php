<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class MountPointUsage
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("Type")]
    private ?string $type = null;

    #[SerializedName("DiskSpaceResult")]
    private ?DiskSpaceResult $diskSpaceResult = null;

    #[SerializedName("IoStatsResult")]
    private ?IoStatsResult $ioStatsResult = null;

    #[SerializedName("UsedSpace")]
    private ?int $usedSpace = null;

    #[SerializedName("UsedSpaceByTempBuffers")]
    private ?int $usedSpaceByTempBuffers = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function getDiskSpaceResult(): ?DiskSpaceResult
    {
        return $this->diskSpaceResult;
    }

    public function setDiskSpaceResult(?DiskSpaceResult $diskSpaceResult): void
    {
        $this->diskSpaceResult = $diskSpaceResult;
    }

    public function getIoStatsResult(): ?IoStatsResult
    {
        return $this->ioStatsResult;
    }

    public function setIoStatsResult(?IoStatsResult $ioStatsResult): void
    {
        $this->ioStatsResult = $ioStatsResult;
    }

    public function getUsedSpace(): ?int
    {
        return $this->usedSpace;
    }

    public function setUsedSpace(?int $usedSpace): void
    {
        $this->usedSpace = $usedSpace;
    }

    public function getUsedSpaceByTempBuffers(): ?int
    {
        return $this->usedSpaceByTempBuffers;
    }

    public function setUsedSpaceByTempBuffers(?int $usedSpaceByTempBuffers): void
    {
        $this->usedSpaceByTempBuffers = $usedSpaceByTempBuffers;
    }
}
