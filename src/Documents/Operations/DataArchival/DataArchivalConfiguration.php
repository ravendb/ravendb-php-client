<?php

namespace RavenDB\Documents\Operations\DataArchival;

use Symfony\Component\Serializer\Attribute\SerializedName;

class DataArchivalConfiguration
{
    #[SerializedName("Disabled")]
    private bool $disabled = false;
    #[SerializedName("ArchiveFrequencyInSec")]
    private ?int $archiveFrequencyInSec = null;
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

    public function getArchiveFrequencyInSec(): ?int
    {
        return $this->archiveFrequencyInSec;
    }

    public function setArchiveFrequencyInSec(?int $archiveFrequencyInSec): void
    {
        $this->archiveFrequencyInSec = $archiveFrequencyInSec;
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
