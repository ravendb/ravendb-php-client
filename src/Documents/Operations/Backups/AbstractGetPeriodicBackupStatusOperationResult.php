<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class AbstractGetPeriodicBackupStatusOperationResult
{
    #[SerializedName("IsSharded")]
    private bool $sharded = false;

    public function isSharded(): bool
    {
        return $this->sharded;
    }

    public function setSharded(bool $sharded): void
    {
        $this->sharded = $sharded;
    }
}
