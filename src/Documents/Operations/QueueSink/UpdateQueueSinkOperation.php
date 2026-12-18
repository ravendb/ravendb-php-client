<?php

namespace RavenDB\Documents\Operations\QueueSink;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class UpdateQueueSinkOperation implements MaintenanceOperationInterface
{
    private int $taskId;
    private ?QueueSinkConfiguration $configuration;

    public function __construct(int $taskId, ?QueueSinkConfiguration $configuration)
    {
        $this->taskId = $taskId;
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new UpdateQueueSinkCommand($this->taskId, $this->configuration);
    }
}
