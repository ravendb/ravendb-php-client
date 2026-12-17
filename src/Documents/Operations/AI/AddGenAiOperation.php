<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Documents\StartingPointChangeVector;
use RavenDB\Http\RavenCommand;

class AddGenAiOperation implements MaintenanceOperationInterface
{
    private ?GenAiConfiguration $configuration;
    private ?StartingPointChangeVector $startingPoint;

    public function __construct(?GenAiConfiguration $configuration, ?StartingPointChangeVector $startingPoint = null)
    {
        $this->configuration = $configuration;
        $this->startingPoint = $startingPoint;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new AddGenAiCommand($this->configuration, $this->startingPoint);
    }
}
