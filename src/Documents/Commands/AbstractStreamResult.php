<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Json\MetadataAsDictionary;

abstract class AbstractStreamResult
{
    private ?string $id = null;
    private ?string $changeVector = null;
    private ?MetadataAsDictionary $metadata = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getChangeVector(): ?string
    {
        return $this->changeVector;
    }

    public function setChangeVector(?string $changeVector): void
    {
        $this->changeVector = $changeVector;
    }

    public function getMetadata(): ?MetadataAsDictionary
    {
        return $this->metadata;
    }

    public function setMetadata(?MetadataAsDictionary $metadata): void
    {
        $this->metadata = $metadata;
    }
}
