<?php

namespace RavenDB\ServerWide\Operations\Logs;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AdminLogsConfiguration
{
    #[SerializedName("CurrentMinLevel")]
    private ?LogLevel $currentMinLevel = null;

    #[SerializedName("CurrentFilters")]
    private ?LogFilterList $currentFilters = null;

    #[SerializedName("CurrentLogFilterDefaultAction")]
    private ?LogFilterAction $currentLogFilterDefaultAction = null;

    public function getCurrentMinLevel(): ?LogLevel
    {
        return $this->currentMinLevel;
    }

    public function setCurrentMinLevel(?LogLevel $currentMinLevel): void
    {
        $this->currentMinLevel = $currentMinLevel;
    }

    public function getCurrentFilters(): ?LogFilterList
    {
        return $this->currentFilters;
    }

    public function setCurrentFilters(?LogFilterList $currentFilters): void
    {
        $this->currentFilters = $currentFilters;
    }

    public function getCurrentLogFilterDefaultAction(): ?LogFilterAction
    {
        return $this->currentLogFilterDefaultAction;
    }

    public function setCurrentLogFilterDefaultAction(?LogFilterAction $currentLogFilterDefaultAction): void
    {
        $this->currentLogFilterDefaultAction = $currentLogFilterDefaultAction;
    }
}
