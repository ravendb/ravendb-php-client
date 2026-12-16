<?php

namespace RavenDB\Documents\Operations\Revisions;

use RavenDB\Exceptions\IllegalStateException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class EnforceRevisionsConfigurationOperationParameters extends RevisionsOperationParameters
{
    #[SerializedName('IncludeForceCreated')]
    private bool $includeForceCreated = false;

    #[SerializedName('MaxOpsPerSecond')]
    private ?int $maxOpsPerSecond = null;

    public function isIncludeForceCreated(): bool
    {
        return $this->includeForceCreated;
    }

    public function setIncludeForceCreated(bool $includeForceCreated): void
    {
        $this->includeForceCreated = $includeForceCreated;
    }

    public function getMaxOpsPerSecond(): ?int
    {
        return $this->maxOpsPerSecond;
    }

    public function setMaxOpsPerSecond(?int $maxOpsPerSecond): void
    {
        if ($maxOpsPerSecond !== null && $maxOpsPerSecond <= 0) {
            throw new IllegalStateException("MaxOpsPerSecond must be greater than 0");
        }
        $this->maxOpsPerSecond = $maxOpsPerSecond;
    }
}
