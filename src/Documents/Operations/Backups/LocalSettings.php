<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class LocalSettings extends BackupSettings
{
    #[SerializedName("FolderPath")]
    private ?string $folderPath = null;

    #[SerializedName("ShardNumber")]
    private ?int $shardNumber = null;

    public function getFolderPath(): ?string
    {
        return $this->folderPath;
    }

    public function setFolderPath(?string $folderPath): void
    {
        $this->folderPath = $folderPath;
    }

    public function getShardNumber(): ?int
    {
        return $this->shardNumber;
    }

    public function setShardNumber(?int $shardNumber): void
    {
        $this->shardNumber = $shardNumber;
    }
}
