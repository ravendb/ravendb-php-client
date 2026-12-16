<?php

namespace RavenDB\Documents\Operations\Revisions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DeleteRevisionsOperationResult
{
    #[SerializedName('TotalDeletes')]
    private int $totalDeletes = 0;

    public function getTotalDeletes(): int
    {
        return $this->totalDeletes;
    }

    public function setTotalDeletes(int $totalDeletes): void
    {
        $this->totalDeletes = $totalDeletes;
    }
}
