<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Operations\MaintenanceOperationInterface;
use RavenDB\Http\RavenCommand;

class GetConversationMessagesOperation implements MaintenanceOperationInterface
{
    private GetConversationMessagesOptions $parameters;

    public function __construct(string|GetConversationMessagesOptions|null $conversationIdOrParameters)
    {
        $this->parameters = $conversationIdOrParameters instanceof GetConversationMessagesOptions
            ? $conversationIdOrParameters
            : new GetConversationMessagesOptions($conversationIdOrParameters);

        $this->parameters->validate();
    }

    public function getCommand(DocumentConventions $conventions): RavenCommand
    {
        return new GetConversationMessagesCommand($this->parameters);
    }
}
