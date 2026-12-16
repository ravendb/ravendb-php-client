<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Documents\Smuggler\Counts;
use RavenDB\Documents\Smuggler\SmugglerProgress;
use Symfony\Component\Serializer\Attribute\SerializedName;

class BackupProgress extends SmugglerProgress
{
    #[SerializedName("SnapshotBackup")]
    private ?Counts $snapshotBackup = null;

    #[SerializedName("S3Backup")]
    private ?UploadToS3 $s3Backup = null;

    #[SerializedName("AzureBackup")]
    private ?UploadToAzure $azureBackup = null;

    #[SerializedName("GoogleCloudBackup")]
    private ?UploadToGoogleCloud $googleCloudBackup = null;

    #[SerializedName("GlacierBackup")]
    private ?UploadToGlacier $glacierBackup = null;

    #[SerializedName("FtpBackup")]
    private ?UploadToFtp $ftpBackup = null;

    public function getSnapshotBackup(): ?Counts
    {
        return $this->snapshotBackup;
    }

    public function setSnapshotBackup(?Counts $snapshotBackup): void
    {
        $this->snapshotBackup = $snapshotBackup;
    }

    public function getS3Backup(): ?UploadToS3
    {
        return $this->s3Backup;
    }

    public function setS3Backup(?UploadToS3 $s3Backup): void
    {
        $this->s3Backup = $s3Backup;
    }

    public function getAzureBackup(): ?UploadToAzure
    {
        return $this->azureBackup;
    }

    public function setAzureBackup(?UploadToAzure $azureBackup): void
    {
        $this->azureBackup = $azureBackup;
    }

    public function getGoogleCloudBackup(): ?UploadToGoogleCloud
    {
        return $this->googleCloudBackup;
    }

    public function setGoogleCloudBackup(?UploadToGoogleCloud $googleCloudBackup): void
    {
        $this->googleCloudBackup = $googleCloudBackup;
    }

    public function getGlacierBackup(): ?UploadToGlacier
    {
        return $this->glacierBackup;
    }

    public function setGlacierBackup(?UploadToGlacier $glacierBackup): void
    {
        $this->glacierBackup = $glacierBackup;
    }

    public function getFtpBackup(): ?UploadToFtp
    {
        return $this->ftpBackup;
    }

    public function setFtpBackup(?UploadToFtp $ftpBackup): void
    {
        $this->ftpBackup = $ftpBackup;
    }
}
