<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\Etl\UpdateEtlCommand;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class UpdateEmbeddingsGenerationOperation implements MaintenanceOperationInterface
{
    private int $taskId;
    private EmbeddingsGenerationConfiguration $configuration;
    private bool $reset;

    public function __construct(int $taskId, EmbeddingsGenerationConfiguration $configuration, bool $reset = false)
    {
        $this->taskId = $taskId;
        $this->configuration = $configuration;
        $this->reset = $reset;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        $transformationsToReset = $this->reset ? [$this->configuration->getTransformationName()] : null;

        return new UpdateEtlCommand($this->taskId, $this->configuration, $transformationsToReset);
    }
}
