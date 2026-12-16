<?php

namespace RavenDB\Documents\Operations\Backups;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GetPeriodicBackupStatusOperationResult extends AbstractGetPeriodicBackupStatusOperationResult
{
    #[SerializedName("Status")]
    private ?PeriodicBackupStatus $status = null;

    public function getStatus(): ?PeriodicBackupStatus
    {
        return $this->status;
    }

    public function setStatus(?PeriodicBackupStatus $status): void
    {
        $this->status = $status;
    }
}
