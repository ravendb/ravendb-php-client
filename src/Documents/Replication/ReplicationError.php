<?php

namespace RavenDB\Documents\Replication;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ReplicationError
{
    #[SerializedName("Error")]
    private ?string $error = null;

    #[SerializedName("Timestamp")]
    private ?DateTimeInterface $timestamp = null;

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): void
    {
        $this->error = $error;
    }

    public function getTimestamp(): ?DateTimeInterface
    {
        return $this->timestamp;
    }

    public function setTimestamp(?DateTimeInterface $timestamp): void
    {
        $this->timestamp = $timestamp;
    }

    public function __toString(): string
    {
        return "Error: " . $this->error;
    }
}
