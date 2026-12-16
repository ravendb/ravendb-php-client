<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class GetSchemaValidationConfiguration implements MaintenanceOperationInterface
{
    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetSchemaValidationCommand();
    }
}
