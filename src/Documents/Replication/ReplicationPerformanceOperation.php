<?php

namespace RavenDB\Documents\Replication;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReplicationPerformanceOperation
{
    #[SerializedName("Name")]
    private ?string $name = null;

    #[SerializedName("DurationInMs")]
    private ?float $durationInMs = null;

    #[SerializedName("Operations")]
    private ?ReplicationPerformanceOperationArray $operations = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getDurationInMs(): ?float
    {
        return $this->durationInMs;
    }

    public function setDurationInMs(?float $durationInMs): void
    {
        $this->durationInMs = $durationInMs;
    }

    public function getOperations(): ?ReplicationPerformanceOperationArray
    {
        return $this->operations;
    }

    public function setOperations(?ReplicationPerformanceOperationArray $operations): void
    {
        $this->operations = $operations;
    }
}
