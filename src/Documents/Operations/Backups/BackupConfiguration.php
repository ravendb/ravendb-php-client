<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class BackupConfiguration
{
    #[SerializedName("BackupType")]
    private BackupType $backupType;

    #[SerializedName("BackupUploadMode")]
    private BackupUploadMode $backupUploadMode;

    #[SerializedName("SnapshotSettings")]
    private ?SnapshotSettings $snapshotSettings = null;

    #[SerializedName("BackupEncryptionSettings")]
    private ?BackupEncryptionSettings $backupEncryptionSettings = null;

    #[SerializedName("MaxReadOpsPerSecond")]
    private ?int $maxReadOpsPerSecond = null;

    #[SerializedName("LocalSettings")]
    private ?LocalSettings $localSettings = null;

    #[SerializedName("S3Settings")]
    private ?S3Settings $s3Settings = null;

    #[SerializedName("GlacierSettings")]
    private ?GlacierSettings $glacierSettings = null;

    #[SerializedName("AzureSettings")]
    private ?AzureSettings $azureSettings = null;

    #[SerializedName("FtpSettings")]
    private ?FtpSettings $ftpSettings = null;

    #[SerializedName("GoogleCloudSettings")]
    private ?GoogleCloudSettings $googleCloudSettings = null;

    public function __construct()
    {
        $this->backupType = BackupType::backup();
        $this->backupUploadMode = BackupUploadMode::default();
    }

    public function getBackupType(): BackupType
    {
        return $this->backupType;
    }

    public function setBackupType(BackupType $backupType): void
    {
        $this->backupType = $backupType;
    }

    public function getBackupUploadMode(): BackupUploadMode
    {
        return $this->backupUploadMode;
    }

    public function setBackupUploadMode(BackupUploadMode $backupUploadMode): void
    {
        $this->backupUploadMode = $backupUploadMode;
    }

    public function getSnapshotSettings(): ?SnapshotSettings
    {
        return $this->snapshotSettings;
    }

    public function setSnapshotSettings(?SnapshotSettings $snapshotSettings): void
    {
        $this->snapshotSettings = $snapshotSettings;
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

    public function getLocalSettings(): ?LocalSettings
    {
        return $this->localSettings;
    }

    public function setLocalSettings(?LocalSettings $localSettings): void
    {
        $this->localSettings = $localSettings;
    }

    public function getS3Settings(): ?S3Settings
    {
        return $this->s3Settings;
    }

    public function setS3Settings(?S3Settings $s3Settings): void
    {
        $this->s3Settings = $s3Settings;
    }

    public function getGlacierSettings(): ?GlacierSettings
    {
        return $this->glacierSettings;
    }

    public function setGlacierSettings(?GlacierSettings $glacierSettings): void
    {
        $this->glacierSettings = $glacierSettings;
    }

    public function getAzureSettings(): ?AzureSettings
    {
        return $this->azureSettings;
    }

    public function setAzureSettings(?AzureSettings $azureSettings): void
    {
        $this->azureSettings = $azureSettings;
    }

    public function getFtpSettings(): ?FtpSettings
    {
        return $this->ftpSettings;
    }

    public function setFtpSettings(?FtpSettings $ftpSettings): void
    {
        $this->ftpSettings = $ftpSettings;
    }

    public function getGoogleCloudSettings(): ?GoogleCloudSettings
    {
        return $this->googleCloudSettings;
    }

    public function setGoogleCloudSettings(?GoogleCloudSettings $googleCloudSettings): void
    {
        $this->googleCloudSettings = $googleCloudSettings;
    }

    #[Ignore]
    public function hasBackup(): bool
    {
        return self::canBackupUsing($this->localSettings) || $this->hasCloudBackup();
    }

    #[Ignore]
    public function hasCloudBackup(): bool
    {
        return self::canBackupUsing($this->s3Settings)
            || self::canBackupUsing($this->glacierSettings)
            || self::canBackupUsing($this->azureSettings)
            || self::canBackupUsing($this->googleCloudSettings)
            || self::canBackupUsing($this->ftpSettings);
    }

    public function validateDestinations(?string &$message = null): bool
    {
        if (!$this->hasBackup()) {
            $message = "The backup configuration target no destinations";
            return false;
        }

        $message = null;
        return true;
    }

    /**
     * @return array<string> destination names as the server reports them, for example "Amazon S3"
     */
    #[Ignore]
    public function getFullBackupDestinations(): array
    {
        $destinations = [
            'Local' => $this->localSettings,
            'Amazon S3' => $this->s3Settings,
            'Amazon Glacier' => $this->glacierSettings,
            'Azure' => $this->azureSettings,
            'Google Cloud' => $this->googleCloudSettings,
            'FTP' => $this->ftpSettings,
        ];

        return array_keys(array_filter($destinations, fn(?BackupSettings $settings) => $settings !== null && !$settings->isDisabled()));
    }

    private static function canBackupUsing(?BackupSettings $settings): bool
    {
        return $settings !== null && !$settings->isDisabled() && self::hasSettings($settings);
    }

    private static function hasSettings(BackupSettings $settings): bool
    {
        $exec = $settings->getGetBackupConfigurationScript()?->getExec();
        if ($exec !== null && trim($exec) !== '') {
            return true;
        }

        $target = match (true) {
            $settings instanceof LocalSettings => $settings->getFolderPath(),
            $settings instanceof S3Settings, $settings instanceof GoogleCloudSettings => $settings->getBucketName(),
            $settings instanceof GlacierSettings => $settings->getVaultName(),
            $settings instanceof AzureSettings => $settings->getStorageContainer(),
            $settings instanceof FtpSettings => $settings->getUrl(),
            default => null,
        };

        return $target !== null && trim($target) !== '';
    }
}
