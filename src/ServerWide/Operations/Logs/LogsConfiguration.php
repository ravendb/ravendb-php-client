<?php

namespace RavenDB\ServerWide\Operations\Logs;

use Symfony\Component\Serializer\Attribute\SerializedName;

class LogsConfiguration
{
    #[SerializedName("Path")]
    private ?string $path = null;

    #[SerializedName("CurrentMinLevel")]
    private ?LogLevel $currentMinLevel = null;

    #[SerializedName("CurrentFilters")]
    private ?LogFilterList $currentFilters = null;

    #[SerializedName("CurrentLogFilterDefaultAction")]
    private ?LogFilterAction $currentLogFilterDefaultAction = null;

    #[SerializedName("MinLevel")]
    private ?LogLevel $minLevel = null;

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

    public function getCurrentMinLevel(): ?LogLevel
    {
        return $this->currentMinLevel;
    }

    public function setCurrentMinLevel(?LogLevel $currentMinLevel): void
    {
        $this->currentMinLevel = $currentMinLevel;
    }

    public function getCurrentFilters(): ?LogFilterList
    {
        return $this->currentFilters;
    }

    public function setCurrentFilters(?LogFilterList $currentFilters): void
    {
        $this->currentFilters = $currentFilters;
    }

    public function getCurrentLogFilterDefaultAction(): ?LogFilterAction
    {
        return $this->currentLogFilterDefaultAction;
    }

    public function setCurrentLogFilterDefaultAction(?LogFilterAction $currentLogFilterDefaultAction): void
    {
        $this->currentLogFilterDefaultAction = $currentLogFilterDefaultAction;
    }

    public function getMinLevel(): ?LogLevel
    {
        return $this->minLevel;
    }

    public function setMinLevel(?LogLevel $minLevel): void
    {
        $this->minLevel = $minLevel;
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
