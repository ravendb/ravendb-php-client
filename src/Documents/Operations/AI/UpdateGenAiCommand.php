<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Operations\Etl\UpdateEtlCommand;
use RavenDB\Documents\StartingPointChangeVector;
use RavenDB\Http\ServerNode;

class UpdateGenAiCommand extends UpdateEtlCommand
{
    private StartingPointChangeVector $startingPoint;

    public function __construct(int $taskId, GenAiConfiguration $configuration, ?StartingPointChangeVector $startingPoint = null, ?array $transformationsToReset = null)
    {
        parent::__construct($taskId, $configuration, $transformationsToReset);
        $this->startingPoint = $startingPoint ?? StartingPointChangeVector::doNotChange();
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return parent::createUrl($serverNode) . "&changeVector=" . rawurlencode($this->startingPoint->getValue());
    }
}
