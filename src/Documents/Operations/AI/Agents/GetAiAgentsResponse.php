<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use Symfony\Component\Serializer\Attribute\SerializedName;

class GetAiAgentsResponse
{
    #[SerializedName("AiAgents")]
    private ?AiAgentConfigurationList $aiAgents = null;

    public function getAiAgents(): ?AiAgentConfigurationList
    {
        return $this->aiAgents;
    }

    public function setAiAgents(null|AiAgentConfigurationList|array $aiAgents): void
    {
        $this->aiAgents = is_array($aiAgents) ? AiAgentConfigurationList::fromArray($aiAgents) : $aiAgents;
    }
}
