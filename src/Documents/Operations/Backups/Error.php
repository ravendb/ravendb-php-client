<?php

namespace RavenDB\Documents\Operations\Backups;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class Error
{
    #[SerializedName("Exception")]
    private ?string $exception = null;

    #[SerializedName("At")]
    private ?DateTimeInterface $at = null;

    public function getException(): ?string
    {
        return $this->exception;
    }

    public function setException(?string $exception): void
    {
        $this->exception = $exception;
    }

    public function getAt(): ?DateTimeInterface
    {
        return $this->at;
    }

    public function setAt(?DateTimeInterface $at): void
    {
        $this->at = $at;
    }
}
