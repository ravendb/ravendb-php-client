<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class CloudUploadStatus extends BackupStatus
{
    #[SerializedName("Skipped")]
    private bool $skipped = false;

    #[SerializedName("UploadProgress")]
    private ?UploadProgress $uploadProgress = null;

    public function isSkipped(): bool
    {
        return $this->skipped;
    }

    public function setSkipped(bool $skipped): void
    {
        $this->skipped = $skipped;
    }

    public function getUploadProgress(): ?UploadProgress
    {
        return $this->uploadProgress;
    }

    public function setUploadProgress(?UploadProgress $uploadProgress): void
    {
        $this->uploadProgress = $uploadProgress;
    }
}
