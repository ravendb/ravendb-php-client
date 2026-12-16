<?php

namespace RavenDB\Documents\Operations\Etl;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class UpdateEtlOperation implements MaintenanceOperationInterface
{
    private ?int $taskId = null;
    private ?EtlConfiguration $configuration = null;
    private ?array $transformationsToReset;

    public function __construct(?int $taskId, ?EtlConfiguration $configuration = null, ?array $transformationsToReset = null)
    {
        $this->taskId = $taskId;
        $this->configuration = $configuration;
        $this->transformationsToReset = $transformationsToReset;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new UpdateEtlCommand($this->taskId, $this->configuration, $this->transformationsToReset);
    }
}
