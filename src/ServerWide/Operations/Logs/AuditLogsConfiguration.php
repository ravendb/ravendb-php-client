<?php

namespace RavenDB\ServerWide\Operations\Logs;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AuditLogsConfiguration
{
    #[SerializedName("Path")]
    private ?string $path = null;

    #[SerializedName("Level")]
    private ?LogLevel $level = null;

    #[SerializedName("ArchiveAboveSizeInMb")]
    private int $archiveAboveSizeInMb = 0;

    #[SerializedName("MaxArchiveDays")]
    private ?int $maxArchiveDays = null;

    #[SerializedName("MaxArchiveFiles")]
    private ?int $maxArchiveFiles = null;

    #[SerializedName("EnableArchiveFileCompression")]
    private bool $enableArchiveFileCompression = false;

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function setPath(?string $path): void
    {
        $this->path = $path;
    }

    public function getLevel(): ?LogLevel
    {
        return $this->level;
    }

    public function setLevel(?LogLevel $level): void
    {
        $this->level = $level;
    }

    public function getArchiveAboveSizeInMb(): int
    {
        return $this->archiveAboveSizeInMb;
    }

    public function setArchiveAboveSizeInMb(int $archiveAboveSizeInMb): void
    {
        $this->archiveAboveSizeInMb = $archiveAboveSizeInMb;
    }

    public function getMaxArchiveDays(): ?int
    {
        return $this->maxArchiveDays;
    }

    public function setMaxArchiveDays(?int $maxArchiveDays): void
    {
        $this->maxArchiveDays = $maxArchiveDays;
    }

    public function getMaxArchiveFiles(): ?int
    {
        return $this->maxArchiveFiles;
    }

    public function setMaxArchiveFiles(?int $maxArchiveFiles): void
    {
        $this->maxArchiveFiles = $maxArchiveFiles;
    }

    public function isEnableArchiveFileCompression(): bool
    {
        return $this->enableArchiveFileCompression;
    }

    public function setEnableArchiveFileCompression(bool $enableArchiveFileCompression): void
    {
        $this->enableArchiveFileCompression = $enableArchiveFileCompression;
    }
}
