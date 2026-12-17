<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Documents\StartingPointChangeVector;
use RavenDB\Http\RavenCommand;

class UpdateGenAiOperation implements MaintenanceOperationInterface
{
    private int $taskId;
    private GenAiConfiguration $configuration;
    private ?StartingPointChangeVector $startingPoint;
    private bool $reset;

    public function __construct(int $taskId, GenAiConfiguration $configuration, ?StartingPointChangeVector $startingPoint = null, bool $reset = false)
    {
        $this->taskId = $taskId;
        $this->configuration = $configuration;
        $this->startingPoint = $startingPoint;
        $this->reset = $reset;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        $transformationsToReset = $this->reset ? [$this->configuration->getTransformationName()] : null;

        return new UpdateGenAiCommand($this->taskId, $this->configuration, $this->startingPoint, $transformationsToReset);
    }
}
