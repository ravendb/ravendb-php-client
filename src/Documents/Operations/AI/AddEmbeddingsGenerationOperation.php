<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class AddEmbeddingsGenerationOperation implements MaintenanceOperationInterface
{
    private ?EmbeddingsGenerationConfiguration $configuration;

    public function __construct(?EmbeddingsGenerationConfiguration $configuration)
    {
        $this->configuration = $configuration;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new AddEmbeddingsGenerationCommand($this->configuration);
    }
}
