<?php

namespace RavenDB\ServerWide\Operations\Logs;

use Symfony\Component\Serializer\Attribute\SerializedName;

class MicrosoftLogsConfigurationParameters
{
    #[SerializedName("MinLevel")]
    private ?LogLevel $minLevel = null;

    public function __construct(?LogLevel $minLevel = null)
    {
        $this->minLevel = $minLevel;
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
