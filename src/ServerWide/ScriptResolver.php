<?php

namespace RavenDB\ServerWide;

use DateTimeInterface;
use Symfony\Component\Serializer\Attribute\SerializedName;

class ScriptResolver
{
    #[SerializedName("Script")]
    private string $script;
    #[SerializedName("LastModifiedTime")]
    private ?DateTimeInterface $lastModifiedTime = null;

    public function getScript(): string
    {
        return $this->script;
    }

    public function setScript(string $script): void
    {
        $this->script = $script;
    }

    public function getLastModifiedTime(): ?DateTimeInterface
    {
        return $this->lastModifiedTime;
    }

    public function setLastModifiedTime(?DateTimeInterface $lastModifiedTime): void
    {
        $this->lastModifiedTime = $lastModifiedTime;
    }
}
