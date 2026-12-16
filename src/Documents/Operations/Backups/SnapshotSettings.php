<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class SnapshotSettings
{
    #[SerializedName("CompressionAlgorithm")]
    private ?SnapshotBackupCompressionAlgorithm $compressionAlgorithm = null;

    #[SerializedName("CompressionLevel")]
    private CompressionLevel $compressionLevel;

    #[SerializedName("ExcludeIndexes")]
    private bool $excludeIndexes = false;

    public function __construct()
    {
        $this->compressionLevel = CompressionLevel::optimal();
    }

    public function getCompressionAlgorithm(): ?SnapshotBackupCompressionAlgorithm
    {
        return $this->compressionAlgorithm;
    }

    public function setCompressionAlgorithm(?SnapshotBackupCompressionAlgorithm $compressionAlgorithm): void
    {
        $this->compressionAlgorithm = $compressionAlgorithm;
    }

    public function getCompressionLevel(): CompressionLevel
    {
        return $this->compressionLevel;
    }

    public function setCompressionLevel(CompressionLevel $compressionLevel): void
    {
        $this->compressionLevel = $compressionLevel;
    }

    public function isExcludeIndexes(): bool
    {
        return $this->excludeIndexes;
    }

    public function setExcludeIndexes(bool $excludeIndexes): void
    {
        $this->excludeIndexes = $excludeIndexes;
    }
}
