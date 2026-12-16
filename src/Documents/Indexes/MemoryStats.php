<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Utils\Size;
use Symfony\Component\Serializer\Attribute\SerializedName;

class MemoryStats
{
    #[SerializedName("DiskSize")]
    private ?Size $diskSize = null;

    #[SerializedName("ThreadAllocations")]
    private ?Size $threadAllocations = null;

    #[SerializedName("MemoryBudget")]
    private ?Size $memoryBudget = null;

    public function getDiskSize(): ?Size
    {
        return $this->diskSize;
    }

    public function setDiskSize(?Size $diskSize): void
    {
        $this->diskSize = $diskSize;
    }

    public function getThreadAllocations(): ?Size
    {
        return $this->threadAllocations;
    }

    public function setThreadAllocations(?Size $threadAllocations): void
    {
        $this->threadAllocations = $threadAllocations;
    }

    public function getMemoryBudget(): ?Size
    {
        return $this->memoryBudget;
    }

    public function setMemoryBudget(?Size $memoryBudget): void
    {
        $this->memoryBudget = $memoryBudget;
    }
}
