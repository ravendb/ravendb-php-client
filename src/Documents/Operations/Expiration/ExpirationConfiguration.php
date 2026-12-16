<?php

namespace RavenDB\Documents\Operations\Expiration;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ExpirationConfiguration
{
    #[SerializedName("Disabled")]
    private bool $disabled = false;
    #[SerializedName("DeleteFrequencyInSec")]
    private ?int $deleteFrequencyInSec = null;
    #[SerializedName("MaxItemsToProcess")]
    private ?int $maxItemsToProcess = null;

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getDeleteFrequencyInSec(): ?int
    {
        return $this->deleteFrequencyInSec;
    }

    public function setDeleteFrequencyInSec(?int $deleteFrequencyInSec): void
    {
        $this->deleteFrequencyInSec = $deleteFrequencyInSec;
    }

    public function getMaxItemsToProcess(): ?int
    {
        return $this->maxItemsToProcess;
    }

    public function setMaxItemsToProcess(?int $maxItemsToProcess): void
    {
        $this->maxItemsToProcess = $maxItemsToProcess;
    }
}
