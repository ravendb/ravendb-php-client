<?php

namespace RavenDB\Documents\Operations\DataArchival;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class ConfigureDataArchivalOperation implements MaintenanceOperationInterface
{
    private ?DataArchivalConfiguration $configuration = null;

    public function __construct(?DataArchivalConfiguration $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new ConfigureDataArchivalCommand($this->configuration);
    }
}
