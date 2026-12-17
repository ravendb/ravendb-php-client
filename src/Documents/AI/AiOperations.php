<?php

namespace RavenDB\Documents\AI;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Operations\AI\Agents\AddOrUpdateAiAgentOperation;
use RavenDB\Documents\Operations\AI\Agents\AiAgentConfiguration;
use RavenDB\Documents\Operations\AI\Agents\AiAgentConfigurationResult;
use RavenDB\Documents\Operations\AI\Agents\AiConversationMessagesResult;
use RavenDB\Documents\Operations\AI\Agents\DeleteAiAgentOperation;
use RavenDB\Documents\Operations\AI\Agents\GetAiAgentsOperation;
use RavenDB\Documents\Operations\AI\Agents\GetAiAgentsResponse;
use RavenDB\Documents\Operations\AI\Agents\GetConversationMessagesOperation;
use RavenDB\Documents\Operations\AI\Agents\GetConversationMessagesOptions;
use RavenDB\Documents\Operations\MaintenanceOperationExecutor;
use RavenDB\Utils\StringUtils;

class AiOperations
{
    private DocumentStoreInterface $store;
    private ?string $databaseName;
    private MaintenanceOperationExecutor $executor;

    public function __construct(DocumentStoreInterface $store, ?string $databaseName = null)
    {
        $this->store = $store;
        $this->databaseName = $databaseName ?? $store->getDatabase();
        $this->executor = $store->maintenance()->forDatabase($this->databaseName);
    }

    public function forDatabase(?string $databaseName): AiOperations
    {
        if (StringUtils::equalsIgnoreCase($this->databaseName, $databaseName)) {
            return $this;
        }

        return new AiOperations($this->store, $databaseName);
    }

    public function createAgent(AiAgentConfiguration $configuration, mixed $sampleObject = null): AiAgentConfigurationResult
    {
        return $this->executor->send(new AddOrUpdateAiAgentOperation($configuration, $sampleObject));
    }

    public function deleteAgent(string $agentId): AiAgentConfigurationResult
    {
        return $this->executor->send(new DeleteAiAgentOperation($agentId));
    }

    public function getAgent(string $agentId): ?AiAgentConfiguration
    {
        /** @var GetAiAgentsResponse $response */
        $response = $this->executor->send(new GetAiAgentsOperation($agentId));
        $agents = $response->getAiAgents();

        return $agents === null || count($agents) == 0 ? null : $agents[0];
    }

    public function getAgents(): GetAiAgentsResponse
    {
        return $this->executor->send(new GetAiAgentsOperation());
    }

    public function conversation(
        string $agentId,
        string $conversationId,
        ?AiConversationCreationOptions $creationOptions = null,
        ?string $changeVector = null
    ): AiConversationOperationsInterface {
        return new AiConversation($this->executor, $this->store->getConventions(), $agentId, $conversationId, $creationOptions, $changeVector);
    }

    public function getConversationMessages(string|GetConversationMessagesOptions $conversationIdOrParameters): ?AiConversationMessagesResult
    {
        return $this->executor->send(new GetConversationMessagesOperation($conversationIdOrParameters));
    }
}
