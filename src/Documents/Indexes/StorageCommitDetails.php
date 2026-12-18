<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class StorageCommitDetails
{
    #[SerializedName("NumberOfModifiedPages")]
    private ?int $numberOfModifiedPages = null;

    #[SerializedName("NumberOf4KbsWrittenToDisk")]
    private ?int $numberOf4KbsWrittenToDisk = null;

    public function getNumberOfModifiedPages(): ?int
    {
        return $this->numberOfModifiedPages;
    }

    public function setNumberOfModifiedPages(?int $numberOfModifiedPages): void
    {
        $this->numberOfModifiedPages = $numberOfModifiedPages;
    }

    public function getNumberOf4KbsWrittenToDisk(): ?int
    {
        return $this->numberOf4KbsWrittenToDisk;
    }

    public function setNumberOf4KbsWrittenToDisk(?int $numberOf4KbsWrittenToDisk): void
    {
        $this->numberOf4KbsWrittenToDisk = $numberOf4KbsWrittenToDisk;
    }
}
