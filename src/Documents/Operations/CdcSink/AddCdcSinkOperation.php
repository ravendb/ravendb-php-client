<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class AddCdcSinkOperation implements MaintenanceOperationInterface
{
    private ?CdcSinkConfiguration $configuration;

    public function __construct(?CdcSinkConfiguration $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new AddCdcSinkCommand($this->configuration);
    }
}
