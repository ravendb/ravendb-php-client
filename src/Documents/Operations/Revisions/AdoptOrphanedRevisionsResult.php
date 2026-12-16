<?php

namespace RavenDB\Documents\Operations\Revisions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AdoptOrphanedRevisionsResult extends OperationResult
{
    #[SerializedName('AdoptedCount')]
    private int $adoptedCount = 0;

    public function getAdoptedCount(): int
    {
        return $this->adoptedCount;
    }

    public function setAdoptedCount(int $adoptedCount): void
    {
        $this->adoptedCount = $adoptedCount;
    }
}
