<?php

namespace RavenDB\Documents\Operations\Revisions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RevertResult extends OperationResult
{
    #[SerializedName('RevertedDocuments')]
    private int $revertedDocuments = 0;

    public function getRevertedDocuments(): int
    {
        return $this->revertedDocuments;
    }

    public function setRevertedDocuments(int $revertedDocuments): void
    {
        $this->revertedDocuments = $revertedDocuments;
    }
}
