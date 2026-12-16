<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class RestoreBackupConfigurationBase
{
    #[SerializedName("DatabaseName")]
    private ?string $databaseName = null;

    #[SerializedName("LastFileNameToRestore")]
    private ?string $lastFileNameToRestore = null;

    #[SerializedName("DataDirectory")]
    private ?string $dataDirectory = null;

    #[SerializedName("EncryptionKey")]
    private ?string $encryptionKey = null;

    #[SerializedName("DisableOngoingTasks")]
    private bool $disableOngoingTasks = false;

    #[SerializedName("SkipIndexes")]
    private bool $skipIndexes = false;

    #[SerializedName("Type")]
    private RestoreType $type;

    #[SerializedName("BackupEncryptionSettings")]
    private ?BackupEncryptionSettings $backupEncryptionSettings = null;

    #[SerializedName("MaxReadOpsPerSecond")]
    private ?int $maxReadOpsPerSecond = null;

    protected function __construct(RestoreType $type)
    {
        $this->type = $type;
    }

    public function getDatabaseName(): ?string
    {
        return $this->databaseName;
    }

    public function setDatabaseName(?string $databaseName): void
    {
        $this->databaseName = $databaseName;
    }

    public function getLastFileNameToRestore(): ?string
    {
        return $this->lastFileNameToRestore;
    }

    public function setLastFileNameToRestore(?string $lastFileNameToRestore): void
    {
        $this->lastFileNameToRestore = $lastFileNameToRestore;
    }

    public function getDataDirectory(): ?string
    {
        return $this->dataDirectory;
    }

    public function setDataDirectory(?string $dataDirectory): void
    {
        $this->dataDirectory = $dataDirectory;
    }

    public function getEncryptionKey(): ?string
    {
        return $this->encryptionKey;
    }

    public function setEncryptionKey(?string $encryptionKey): void
    {
        $this->encryptionKey = $encryptionKey;
    }

    public function isDisableOngoingTasks(): bool
    {
        return $this->disableOngoingTasks;
    }

    public function setDisableOngoingTasks(bool $disableOngoingTasks): void
    {
        $this->disableOngoingTasks = $disableOngoingTasks;
    }

    public function isSkipIndexes(): bool
    {
        return $this->skipIndexes;
    }

    public function setSkipIndexes(bool $skipIndexes): void
    {
        $this->skipIndexes = $skipIndexes;
    }

    public function getType(): RestoreType
    {
        return $this->type;
    }

    public function getBackupEncryptionSettings(): ?BackupEncryptionSettings
    {
        return $this->backupEncryptionSettings;
    }

    public function setBackupEncryptionSettings(?BackupEncryptionSettings $backupEncryptionSettings): void
    {
        $this->backupEncryptionSettings = $backupEncryptionSettings;
    }

    public function getMaxReadOpsPerSecond(): ?int
    {
        return $this->maxReadOpsPerSecond;
    }

    public function setMaxReadOpsPerSecond(?int $maxReadOpsPerSecond): void
    {
        $this->maxReadOpsPerSecond = $maxReadOpsPerSecond;
    }

    public function __clone()
    {
        if ($this->backupEncryptionSettings !== null) {
            $this->backupEncryptionSettings = clone $this->backupEncryptionSettings;
        }
    }
}
