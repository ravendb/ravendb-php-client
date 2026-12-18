<?php

namespace RavenDB\Documents\Operations\CdcSink;

use Symfony\Component\Serializer\Attribute\SerializedName;

class CdcSinkOnDeleteConfig
{
    #[SerializedName("Patch")]
    private ?string $patch = null;

    #[SerializedName("IgnoreDeletes")]
    private bool $ignoreDeletes = false;

    public function getPatch(): ?string
    {
        return $this->patch;
    }

    public function setPatch(?string $patch): void
    {
        $this->patch = $patch;
    }

    public function isIgnoreDeletes(): bool
    {
        return $this->ignoreDeletes;
    }

    public function setIgnoreDeletes(bool $ignoreDeletes): void
    {
        $this->ignoreDeletes = $ignoreDeletes;
    }
}
