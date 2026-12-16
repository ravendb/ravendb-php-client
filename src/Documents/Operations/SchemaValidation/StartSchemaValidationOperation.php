<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;
use RavenDB\Utils\StringUtils;

class StartSchemaValidationOperation implements MaintenanceOperationInterface
{
    private StartSchemaValidationParameters $parameters;

    public function __construct(?StartSchemaValidationParameters $parameters)
    {
        if ($parameters == null) {
            throw new IllegalArgumentException("Parameters cannot be null");
        }

        if (StringUtils::isBlank($parameters->getSchemaDefinition())) {
            throw new IllegalArgumentException("Schema must be provided.");
        }

        if (StringUtils::isBlank($parameters->getCollection())) {
            throw new IllegalArgumentException("Collection must be provided.");
        }

        if ($parameters->getMaxErrorMessages() !== null && $parameters->getMaxErrorMessages() < 0) {
            throw new IllegalArgumentException("Property MaxErrorMessages must be >= 0.");
        }

        if ($parameters->getMaxDocumentsToValidate() !== null && $parameters->getMaxDocumentsToValidate() <= 0) {
            throw new IllegalArgumentException("Property MaxDocumentsToValidate must be > 0.");
        }

        $this->parameters = $parameters;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new StartSchemaValidationCommand($this->parameters);
    }
}
