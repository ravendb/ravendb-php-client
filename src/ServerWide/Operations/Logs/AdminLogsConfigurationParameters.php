<?php

namespace RavenDB\ServerWide\Operations\Logs;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AdminLogsConfigurationParameters
{
    #[SerializedName("MinLevel")]
    private ?LogLevel $minLevel = null;

    #[SerializedName("Filters")]
    private ?LogFilterList $filters = null;

    #[SerializedName("LogFilterDefaultAction")]
    private ?LogFilterAction $logFilterDefaultAction = null;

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

    public function getFilters(): ?LogFilterList
    {
        return $this->filters;
    }

    public function setFilters(?LogFilterList $filters): void
    {
        $this->filters = $filters;
    }

    public function getLogFilterDefaultAction(): ?LogFilterAction
    {
        return $this->logFilterDefaultAction;
    }

    public function setLogFilterDefaultAction(?LogFilterAction $logFilterDefaultAction): void
    {
        $this->logFilterDefaultAction = $logFilterDefaultAction;
    }
}
