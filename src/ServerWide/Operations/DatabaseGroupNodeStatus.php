<?php

namespace RavenDB\ServerWide\Operations;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DatabaseGroupNodeStatus
{
    #[SerializedName("LastStatus")]
    private ?DatabasePromotionStatus $lastStatus = null;

    #[SerializedName("LastError")]
    private ?string $lastError = null;

    public function getLastStatus(): ?DatabasePromotionStatus
    {
        return $this->lastStatus;
    }

    public function setLastStatus(?DatabasePromotionStatus $lastStatus): void
    {
        $this->lastStatus = $lastStatus;
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    public function setLastError(?string $lastError): void
    {
        $this->lastError = $lastError;
    }
}
