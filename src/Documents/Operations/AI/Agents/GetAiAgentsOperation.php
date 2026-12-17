<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\RavenCommand;

class GetAiAgentsOperation implements MaintenanceOperationInterface
{
    private ?string $agentId;

    public function __construct(?string $agentId = null)
    {
        if ($agentId === '') {
            throw new IllegalArgumentException("agentId cannot be empty");
        }

        $this->agentId = $agentId;
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetAiAgentOperationCommand($this->agentId);
    }
}
