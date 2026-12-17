<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;

class DeleteAiAgentOperation implements MaintenanceOperationInterface
{
    private string $identifier;

    public function __construct(?string $identifier)
    {
        if ($identifier === null || $identifier === '') {
            throw new IllegalArgumentException("identifier cannot be null or empty");
        }

        $this->identifier = $identifier;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new DeleteAiAgentOperationCommand($this->identifier);
    }
}
