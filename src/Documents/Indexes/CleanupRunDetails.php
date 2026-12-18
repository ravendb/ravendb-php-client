<?php

namespace RavenDB\Documents\Indexes;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CleanupRunDetails
{
    #[SerializedName("DeleteSuccesses")]
    private ?int $deleteSuccesses = null;

    #[SerializedName("BatchCompleteReason")]
    private ?string $batchCompleteReason = null;

    public function getDeleteSuccesses(): ?int
    {
        return $this->deleteSuccesses;
    }

    public function setDeleteSuccesses(?int $deleteSuccesses): void
    {
        $this->deleteSuccesses = $deleteSuccesses;
    }

    public function getBatchCompleteReason(): ?string
    {
        return $this->batchCompleteReason;
    }

    public function setBatchCompleteReason(?string $batchCompleteReason): void
    {
        $this->batchCompleteReason = $batchCompleteReason;
    }
}
