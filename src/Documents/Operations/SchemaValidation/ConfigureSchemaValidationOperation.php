<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class ConfigureSchemaValidationOperation implements MaintenanceOperationInterface
{
    private ?SchemaValidationConfiguration $configuration = null;

    public function __construct(?SchemaValidationConfiguration $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new ConfigureSchemaValidationCommand($this->configuration);
    }
}
