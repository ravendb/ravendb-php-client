<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkPostgresSettings
{
    #[SerializedName("PublicationName")]
    private ?string $publicationName = null;

    #[SerializedName("SlotName")]
    private ?string $slotName = null;

    public function getPublicationName(): ?string
    {
        return $this->publicationName;
    }

    public function setPublicationName(?string $publicationName): void
    {
        $this->publicationName = $publicationName;
    }

    public function getSlotName(): ?string
    {
        return $this->slotName;
    }

    public function setSlotName(?string $slotName): void
    {
        $this->slotName = $slotName;
    }
}
