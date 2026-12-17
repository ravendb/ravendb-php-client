<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetAiAgentOperationCommand extends RavenCommand
{
    private ?string $agentId;

    public function __construct(?string $agentId)
    {
        parent::__construct(GetAiAgentsResponse::class);

        $this->agentId = $agentId;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/ai/agent";

        if ($this->agentId !== null && $this->agentId !== '') {
            $url .= "?agentId=" . rawurlencode($this->agentId);
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
