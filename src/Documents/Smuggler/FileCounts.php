<?php

namespace RavenDB\Documents\Smuggler;

use Symfony\Component\Serializer\Attribute\SerializedName;

class FileCounts
{
    #[SerializedName('CurrentFileName')]
    private ?string $currentFileName = null;
    #[SerializedName('CurrentFile')]
    private ?int $currentFile = null;
    #[SerializedName('FileCount')]
    private ?int $fileCount = null;

    public function getCurrentFileName(): ?string
    {
        return $this->currentFileName;
    }

    public function setCurrentFileName(?string $currentFileName): void
    {
        $this->currentFileName = $currentFileName;
    }

    public function getCurrentFile(): ?int
    {
        return $this->currentFile;
    }

    public function setCurrentFile(?int $currentFile): void
    {
        $this->currentFile = $currentFile;
    }

    public function getFileCount(): ?int
    {
        return $this->fileCount;
    }

    public function setFileCount(?int $fileCount): void
    {
        $this->fileCount = $fileCount;
    }
}
