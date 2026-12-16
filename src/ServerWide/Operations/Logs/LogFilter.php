<?php

namespace RavenDB\ServerWide\Operations\Logs;

use Symfony\Component\Serializer\Attribute\SerializedName;

class LogFilter
{
    #[SerializedName("MinLevel")]
    private ?LogLevel $minLevel = null;

    #[SerializedName("MaxLevel")]
    private ?LogLevel $maxLevel = null;

    #[SerializedName("Condition")]
    private ?string $condition = null;

    #[SerializedName("Action")]
    private ?LogFilterAction $action = null;

    public function getMinLevel(): ?LogLevel
    {
        return $this->minLevel;
    }

    public function setMinLevel(?LogLevel $minLevel): void
    {
        $this->minLevel = $minLevel;
    }

    public function getMaxLevel(): ?LogLevel
    {
        return $this->maxLevel;
    }

    public function setMaxLevel(?LogLevel $maxLevel): void
    {
        $this->maxLevel = $maxLevel;
    }

    public function getCondition(): ?string
    {
        return $this->condition;
    }

    public function setCondition(?string $condition): void
    {
        $this->condition = $condition;
    }

    public function getAction(): ?LogFilterAction
    {
        return $this->action;
    }

    public function setAction(?LogFilterAction $action): void
    {
        $this->action = $action;
    }
}
