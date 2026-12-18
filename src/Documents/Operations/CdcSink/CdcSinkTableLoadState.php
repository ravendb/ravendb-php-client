<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkTableLoadState
{
    #[SerializedName("InitialLoadCompleted")]
    private bool $initialLoadCompleted = false;

    #[SerializedName("LastKeyValues")]
    private ?array $lastKeyValues = null;

    #[SerializedName("KeyColumns")]
    private ?array $keyColumns = null;

    public function isInitialLoadCompleted(): bool
    {
        return $this->initialLoadCompleted;
    }

    public function setInitialLoadCompleted(bool $initialLoadCompleted): void
    {
        $this->initialLoadCompleted = $initialLoadCompleted;
    }

    public function getLastKeyValues(): ?array
    {
        return $this->lastKeyValues;
    }

    public function setLastKeyValues(?array $lastKeyValues): void
    {
        $this->lastKeyValues = $lastKeyValues;
    }

    public function getKeyColumns(): ?array
    {
        return $this->keyColumns;
    }

    public function setKeyColumns(?array $keyColumns): void
    {
        $this->keyColumns = $keyColumns;
    }
}
