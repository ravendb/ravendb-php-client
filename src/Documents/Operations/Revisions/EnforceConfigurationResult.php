<?php

namespace RavenDB\Documents\Operations\Revisions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class EnforceConfigurationResult extends OperationResult
{
    #[SerializedName('RemovedRevisions')]
    private int $removedRevisions = 0;

    public function getRemovedRevisions(): int
    {
        return $this->removedRevisions;
    }

    public function setRemovedRevisions(int $removedRevisions): void
    {
        $this->removedRevisions = $removedRevisions;
    }
}
