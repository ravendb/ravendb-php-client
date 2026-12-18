<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class UpdateCdcSinkOperation implements MaintenanceOperationInterface
{
    private int $taskId;
    private ?CdcSinkConfiguration $configuration;

    public function __construct(int $taskId, ?CdcSinkConfiguration $configuration)
    {
        $this->taskId = $taskId;
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new UpdateCdcSinkCommand($this->taskId, $this->configuration);
    }
}
