<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Smuggler\Counts;
use RavenDB\Documents\Smuggler\FileCounts;
use RavenDB\Documents\Smuggler\SmugglerProgress;
use Symfony\Component\Serializer\Attribute\SerializedName;

class RestoreProgress extends SmugglerProgress
{
    #[SerializedName("SnapshotRestore")]
    private ?Counts $snapshotRestore = null;

    #[SerializedName("Files")]
    private ?FileCounts $files = null;

    public function getSnapshotRestore(): ?Counts
    {
        return $this->snapshotRestore;
    }

    public function setSnapshotRestore(?Counts $snapshotRestore): void
    {
        $this->snapshotRestore = $snapshotRestore;
    }

    public function getFiles(): ?FileCounts
    {
        return $this->files;
    }

    public function setFiles(?FileCounts $files): void
    {
        $this->files = $files;
    }
}
