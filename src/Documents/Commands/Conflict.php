<?php

namespace RavenDB\Documents\Commands;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class Conflict
{
    #[SerializedName("LastModified")]
    private ?DateTimeInterface $lastModified = null;

    #[SerializedName("ChangeVector")]
    private ?string $changeVector = null;

    #[SerializedName("Doc")]
    private ?array $doc = null;

    public function getLastModified(): ?DateTimeInterface
    {
        return $this->lastModified;
    }

    public function setLastModified(?DateTimeInterface $lastModified): void
    {
        $this->lastModified = $lastModified;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function setChangeVector(?string $changeVector): void
    {
        $this->changeVector = $changeVector;
    }

    public function getDoc(): ?array
    {
        return $this->doc;
    }

    public function setDoc(?array $doc): void
    {
        $this->doc = $doc;
    }
}
