<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Smuggler\Counts;
use RavenDB\Documents\Smuggler\FileCounts;
use RavenDB\Documents\Smuggler\SmugglerProgress;
use RavenDB\Documents\Smuggler\SmugglerResult;
use Symfony\Component\Serializer\Attribute\SerializedName;

class RestoreResult extends SmugglerResult
{
    #[SerializedName("DataDirectory")]
    private ?string $dataDirectory = null;

    #[SerializedName("JournalStoragePath")]
    private ?string $journalStoragePath = null;

    #[SerializedName("SnapshotRestore")]
    private ?Counts $snapshotRestore;

    #[SerializedName("Files")]
    private ?FileCounts $files;

    public function __construct()
    {
        $this->snapshotRestore = new Counts();
        $this->files = new FileCounts();
    }

    public function getDataDirectory(): ?string
    {
        return $this->dataDirectory;
    }

    public function setDataDirectory(?string $dataDirectory): void
    {
        $this->dataDirectory = $dataDirectory;
    }

    public function getJournalStoragePath(): ?string
    {
        return $this->journalStoragePath;
    }

    public function setJournalStoragePath(?string $journalStoragePath): void
    {
        $this->journalStoragePath = $journalStoragePath;
    }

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

    protected function createProgress(): SmugglerProgress
    {
        $progress = new RestoreProgress();
        $progress->setSnapshotRestore($this->snapshotRestore);
        $progress->setFiles($this->files);
        return $progress;
    }
}
