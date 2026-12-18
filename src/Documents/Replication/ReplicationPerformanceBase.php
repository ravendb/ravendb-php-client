<?php

namespace RavenDB\Documents\Replication;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class ReplicationPerformanceBase
{
    #[SerializedName("Id")]
    protected ?int $id = null;

    #[SerializedName("Started")]
    protected ?DateTimeInterface $started = null;

    #[SerializedName("DurationInMs")]
    protected ?float $durationInMs = null;

    #[SerializedName("Completed")]
    protected ?DateTimeInterface $completed = null;

    #[SerializedName("BatchSizeInBytes")]
    protected ?int $batchSizeInBytes = null;

    #[SerializedName("Details")]
    protected ?ReplicationPerformanceOperation $details = null;

    #[SerializedName("Errors")]
    protected ?ReplicationErrorArray $errors = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getStarted(): ?DateTimeInterface
    {
        return $this->started;
    }

    public function setStarted(?DateTimeInterface $started): void
    {
        $this->started = $started;
    }

    public function getDurationInMs(): ?float
    {
        return $this->durationInMs;
    }

    public function setDurationInMs(?float $durationInMs): void
    {
        $this->durationInMs = $durationInMs;
    }

    public function getCompleted(): ?DateTimeInterface
    {
        return $this->completed;
    }

    public function setCompleted(?DateTimeInterface $completed): void
    {
        $this->completed = $completed;
    }

    public function getBatchSizeInBytes(): ?int
    {
        return $this->batchSizeInBytes;
    }

    public function setBatchSizeInBytes(?int $batchSizeInBytes): void
    {
        $this->batchSizeInBytes = $batchSizeInBytes;
    }

    public function getDetails(): ?ReplicationPerformanceOperation
    {
        return $this->details;
    }

    public function setDetails(?ReplicationPerformanceOperation $details): void
    {
        $this->details = $details;
    }

    public function getErrors(): ?ReplicationErrorArray
    {
        return $this->errors;
    }

    public function setErrors(?ReplicationErrorArray $errors): void
    {
        $this->errors = $errors;
    }
}
