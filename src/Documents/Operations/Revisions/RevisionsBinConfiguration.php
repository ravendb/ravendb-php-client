<?php

namespace RavenDB\Documents\Operations\Revisions;

use Symfony\Component\Serializer\Attribute\SerializedName;

class RevisionsBinConfiguration
{
    #[SerializedName('Disabled')]
    private bool $disabled = false;

    #[SerializedName('MinimumEntriesAgeToKeepInMin')]
    private int $minimumEntriesAgeToKeepInMin = 30 * 24 * 60;

    #[SerializedName('CleanerFrequencyInSec')]
    private int $cleanerFrequencyInSec = 5 * 60;

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    public function getMinimumEntriesAgeToKeepInMin(): int
    {
        return $this->minimumEntriesAgeToKeepInMin;
    }

    public function setMinimumEntriesAgeToKeepInMin(int $minimumEntriesAgeToKeepInMin): void
    {
        $this->minimumEntriesAgeToKeepInMin = $minimumEntriesAgeToKeepInMin;
    }

    public function getCleanerFrequencyInSec(): int
    {
        return $this->cleanerFrequencyInSec;
    }

    public function setCleanerFrequencyInSec(int $cleanerFrequencyInSec): void
    {
        $this->cleanerFrequencyInSec = $cleanerFrequencyInSec;
    }
}
