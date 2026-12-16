<?php

namespace RavenDB\ServerWide\Operations\Logs;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\ServerWide\Operations\VoidServerOperationInterface;

class SetLogsConfigurationOperation implements VoidServerOperationInterface
{
    private SetLogsConfigurationParameters|array $parameters;

    public function __construct(
        SetLogsConfigurationParameters|LogsConfigurationParameters|MicrosoftLogsConfigurationParameters|AdminLogsConfigurationParameters|null $configuration,
        bool $persist = false
    ) {
        $this->parameters = match (true) {
            $configuration === null => throw new IllegalArgumentException('Configuration cannot be null'),
            $configuration instanceof LogsConfigurationParameters => ['Logs' => $configuration, 'Persist' => $persist],
            $configuration instanceof MicrosoftLogsConfigurationParameters => ['MicrosoftLogs' => $configuration, 'Persist' => $persist],
            $configuration instanceof AdminLogsConfigurationParameters => ['AdminLogs' => $configuration, 'Persist' => $persist],
            default => $configuration,
        };
    }

    public function getCommand(DocumentConventions $conventions): VoidRavenCommand
    {
        return new SetLogsConfigurationCommand($this->parameters);
    }
}
