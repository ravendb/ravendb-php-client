<?php

namespace RavenDB\Documents\Queries;

use RavenDB\Type\Duration;
use RavenDB\Type\StringArray;

class IndexPatchOptions
{
    private Duration $waitForIndexesTimeout;
    private bool $throwOnTimeoutInWaitForIndexes = false;
    private ?StringArray $waitForSpecificIndexes = null;

    public function __construct(?Duration $waitForIndexesTimeout = null)
    {
        $this->waitForIndexesTimeout = $waitForIndexesTimeout ?? Duration::ofSeconds(15);
    }

    public function getWaitForIndexesTimeout(): Duration
    {
        return $this->waitForIndexesTimeout;
    }

    public function setWaitForIndexesTimeout(Duration $waitForIndexesTimeout): void
    {
        $this->waitForIndexesTimeout = $waitForIndexesTimeout;
    }

    public function isThrowOnTimeoutInWaitForIndexes(): bool
    {
        return $this->throwOnTimeoutInWaitForIndexes;
    }

    public function setThrowOnTimeoutInWaitForIndexes(bool $throwOnTimeoutInWaitForIndexes): void
    {
        $this->throwOnTimeoutInWaitForIndexes = $throwOnTimeoutInWaitForIndexes;
    }

    public function getWaitForSpecificIndexes(): ?StringArray
    {
        return $this->waitForSpecificIndexes;
    }

    public function setWaitForSpecificIndexes(StringArray|array|null $waitForSpecificIndexes): void
    {
        $this->waitForSpecificIndexes = is_array($waitForSpecificIndexes)
            ? StringArray::fromArray($waitForSpecificIndexes)
            : $waitForSpecificIndexes;
    }
}
