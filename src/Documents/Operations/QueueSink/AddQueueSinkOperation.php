<?php

namespace RavenDB\Documents\Operations\QueueSink;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class AddQueueSinkOperation implements MaintenanceOperationInterface
{
    private ?QueueSinkConfiguration $configuration;

    public function __construct(?QueueSinkConfiguration $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new AddQueueSinkCommand($this->configuration);
    }
}
