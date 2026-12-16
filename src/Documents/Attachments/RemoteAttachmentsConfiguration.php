<?php

namespace RavenDB\Documents\Attachments;

use RavenDB\Exceptions\IllegalStateException;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class RemoteAttachmentsConfiguration
{
    #[SerializedName("Destinations")]
    private ?RemoteAttachmentsDestinationConfigurationMap $destinations = null;
    #[SerializedName("CheckFrequencyInSec")]
    private ?int $checkFrequencyInSec = null;
    #[SerializedName("MaxItemsToProcess")]
    private ?int $maxItemsToProcess = null;
    #[SerializedName("ConcurrentUploads")]
    private ?int $concurrentUploads = null;
    #[SerializedName("Disabled")]
    private bool $disabled = false;

    public function __construct()
    {
        $this->destinations = new RemoteAttachmentsDestinationConfigurationMap();
    }

    public function getDestinations(): ?RemoteAttachmentsDestinationConfigurationMap
    {
        return $this->destinations;
    }

    public function setDestinations(?RemoteAttachmentsDestinationConfigurationMap $destinations): void
    {
        $this->destinations = $destinations;
    }

    public function getCheckFrequencyInSec(): ?int
    {
        return $this->checkFrequencyInSec;
    }

    public function setCheckFrequencyInSec(?int $checkFrequencyInSec): void
    {
        $this->checkFrequencyInSec = $checkFrequencyInSec;
    }

    public function getMaxItemsToProcess(): ?int
    {
        return $this->maxItemsToProcess;
    }

    public function setMaxItemsToProcess(?int $maxItemsToProcess): void
    {
        $this->maxItemsToProcess = $maxItemsToProcess;
    }

    public function getConcurrentUploads(): ?int
    {
        return $this->concurrentUploads;
    }

    public function setConcurrentUploads(?int $concurrentUploads): void
    {
        $this->concurrentUploads = $concurrentUploads;
    }

    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    public function setDisabled(bool $disabled): void
    {
        $this->disabled = $disabled;
    }

    #[Ignore]
    public function hasDestination(): bool
    {
        if ($this->disabled || empty($this->destinations) || count($this->destinations) == 0) {
            return false;
        }

        foreach ($this->destinations as $destination) {
            if ($destination->hasUploader()) {
                return true;
            }
        }

        return false;
    }

    public function assertConfiguration(?string $databaseName = null): void
    {
        $databaseNameStr = empty($databaseName) ? '' : " for database '" . $databaseName . "'";

        if ($this->checkFrequencyInSec !== null && $this->checkFrequencyInSec <= 0) {
            throw new IllegalStateException("Remote attachments check frequency" . $databaseNameStr . " must be greater than 0.");
        }

        if ($this->maxItemsToProcess !== null && $this->maxItemsToProcess <= 0) {
            throw new IllegalStateException("Max items to process" . $databaseNameStr . " must be greater than 0.");
        }

        if ($this->concurrentUploads !== null && $this->concurrentUploads <= 0) {
            throw new IllegalStateException("Concurrent attachments uploads" . $databaseNameStr . " must be greater than 0.");
        }

        if (empty($this->destinations) || count($this->destinations) == 0) {
            return;
        }

        $keys = [];
        foreach ($this->destinations as $key => $destination) {
            $normalizedKey = strtolower($key);
            if (array_key_exists($normalizedKey, $keys)) {
                throw new IllegalStateException("Destination key '" . $key . "' is duplicate. Duplicate keys are not allowed in remote attachments configuration" . $databaseNameStr . ".");
            }
            $keys[$normalizedKey] = true;

            if ($destination == null) {
                throw new IllegalStateException("Destination configuration for key " . $key . " is null" . $databaseNameStr . ".");
            }

            $destination->assertConfiguration($key, $databaseName);
        }
    }
}
