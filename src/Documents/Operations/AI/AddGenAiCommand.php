<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Operations\Etl\AddEtlCommand;
use RavenDB\Documents\StartingPointChangeVector;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\ServerNode;

class AddGenAiCommand extends AddEtlCommand
{
    private StartingPointChangeVector $startingPoint;

    public function __construct(?GenAiConfiguration $configuration, ?StartingPointChangeVector $startingPoint = null)
    {
        if ($configuration === null) {
            throw new IllegalArgumentException("Configuration cannot be null");
        }

        parent::__construct($configuration);
        $this->resultClass = AddGenAiOperationResult::class;
        $this->startingPoint = $startingPoint ?? StartingPointChangeVector::lastDocument();
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return parent::createUrl($serverNode) . "?changeVector=" . rawurlencode($this->startingPoint->getValue());
    }
}
