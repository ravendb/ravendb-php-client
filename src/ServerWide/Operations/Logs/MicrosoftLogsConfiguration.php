<?php

namespace RavenDB\ServerWide\Operations\Logs;

use Symfony\Component\Serializer\Attribute\SerializedName;

class MicrosoftLogsConfiguration
{
    #[SerializedName("CurrentMinLevel")]
    private ?LogLevel $currentMinLevel = null;

    #[SerializedName("MinLevel")]
    private ?LogLevel $minLevel = null;

    public function getCurrentMinLevel(): ?LogLevel
    {
        return $this->currentMinLevel;
    }

    public function setCurrentMinLevel(?LogLevel $currentMinLevel): void
    {
        $this->currentMinLevel = $currentMinLevel;
    }

    public function getMinLevel(): ?LogLevel
    {
        return $this->minLevel;
    }

    public function setMinLevel(?LogLevel $minLevel): void
    {
        $this->minLevel = $minLevel;
    }
}
