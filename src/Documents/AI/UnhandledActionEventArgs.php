<?php

namespace RavenDB\Documents\AI;

use RavenDB\Documents\Operations\AI\Agents\AiAgentActionRequest;

class UnhandledActionEventArgs
{
    private AiConversationOperationsInterface $sender;
    private AiAgentActionRequest $action;

    public function __construct(AiConversationOperationsInterface $sender, AiAgentActionRequest $action)
    {
        $this->sender = $sender;
        $this->action = $action;
    }

    public function getSender(): AiConversationOperationsInterface
    {
        return $this->sender;
    }

    public function getAction(): AiAgentActionRequest
    {
        return $this->action;
    }
}
