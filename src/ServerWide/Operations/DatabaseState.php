<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Indexes\IndexRunningStatus;
use RavenDB\Type\Duration;
use RavenDB\Utils\Size;
use Symfony\Component\Serializer\Attribute\SerializedName;

class DatabaseState
{
    #[SerializedName("Name")]
    protected ?string $name = null;

    #[SerializedName("TotalSize")]
    protected ?Size $totalSize = null;

    #[SerializedName("TempBuffersSize")]
    protected ?Size $tempBuffersSize = null;

    #[SerializedName("UpTime")]
    protected ?Duration $upTime = null;

    #[SerializedName("BackupInfo")]
    protected ?BackupInfo $backupInfo = null;

    #[SerializedName("DocumentsCount")]
    protected ?int $documentsCount = null;

    #[SerializedName("Alerts")]
    protected ?int $alerts = null;

    #[SerializedName("PerformanceHints")]
    protected ?int $performanceHints = null;

    #[SerializedName("LoadError")]
    protected ?string $loadError = null;

    #[SerializedName("IndexingErrors")]
    protected ?int $indexingErrors = null;

    #[SerializedName("IndexingStatus")]
    protected ?IndexRunningStatus $indexingStatus = null;

    #[SerializedName("TasksErrors")]
    protected ?int $tasksErrors = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getTotalSize(): ?Size
    {
        return $this->totalSize;
    }

    public function setTotalSize(?Size $totalSize): void
    {
        $this->totalSize = $totalSize;
    }

    public function getTempBuffersSize(): ?Size
    {
        return $this->tempBuffersSize;
    }

    public function setTempBuffersSize(?Size $tempBuffersSize): void
    {
        $this->tempBuffersSize = $tempBuffersSize;
    }

    public function getUpTime(): ?Duration
    {
        return $this->upTime;
    }

    public function setUpTime(?Duration $upTime): void
    {
        $this->upTime = $upTime;
    }

    public function getBackupInfo(): ?BackupInfo
    {
        return $this->backupInfo;
    }

    public function setBackupInfo(?BackupInfo $backupInfo): void
    {
        $this->backupInfo = $backupInfo;
    }

    public function getDocumentsCount(): ?int
    {
        return $this->documentsCount;
    }

    public function setDocumentsCount(?int $documentsCount): void
    {
        $this->documentsCount = $documentsCount;
    }

    public function getAlerts(): ?int
    {
        return $this->alerts;
    }

    public function setAlerts(?int $alerts): void
    {
        $this->alerts = $alerts;
    }

    public function getPerformanceHints(): ?int
    {
        return $this->performanceHints;
    }

    public function setPerformanceHints(?int $performanceHints): void
    {
        $this->performanceHints = $performanceHints;
    }

    public function getLoadError(): ?string
    {
        return $this->loadError;
    }

    public function setLoadError(?string $loadError): void
    {
        $this->loadError = $loadError;
    }

    public function getIndexingErrors(): ?int
    {
        return $this->indexingErrors;
    }

    public function setIndexingErrors(?int $indexingErrors): void
    {
        $this->indexingErrors = $indexingErrors;
    }

    public function getIndexingStatus(): ?IndexRunningStatus
    {
        return $this->indexingStatus;
    }

    public function setIndexingStatus(?IndexRunningStatus $indexingStatus): void
    {
        $this->indexingStatus = $indexingStatus;
    }

    public function getTasksErrors(): ?int
    {
        return $this->tasksErrors;
    }

    public function setTasksErrors(?int $tasksErrors): void
    {
        $this->tasksErrors = $tasksErrors;
    }
}
