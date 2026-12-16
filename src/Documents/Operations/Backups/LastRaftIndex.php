<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class LastRaftIndex
{
    #[SerializedName("LastEtag")]
    private ?int $lastEtag = null;

    #[SerializedName("LastFullBackupEtag")]
    private ?int $lastFullBackupEtag = null;

    public function getLastEtag(): ?int
    {
        return $this->lastEtag;
    }

    public function setLastEtag(?int $lastEtag): void
    {
        $this->lastEtag = $lastEtag;
    }

    public function getLastFullBackupEtag(): ?int
    {
        return $this->lastFullBackupEtag;
    }

    public function setLastFullBackupEtag(?int $lastFullBackupEtag): void
    {
        $this->lastFullBackupEtag = $lastFullBackupEtag;
    }
}
