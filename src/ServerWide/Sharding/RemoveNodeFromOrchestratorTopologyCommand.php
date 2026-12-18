<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\RaftIdGenerator;

class RemoveNodeFromOrchestratorTopologyCommand extends RavenCommand implements RaftCommandInterface
{
    public function __construct(
        private readonly string $databaseName,
        private readonly ?string $node
    ) {
        parent::__construct(ModifyOrchestratorTopologyResult::class);

        if (empty($databaseName)) {
            throw new IllegalArgumentException("DatabaseName cannot be null or empty");
        }

        if (empty($node)) {
            throw new IllegalArgumentException("Node cannot be null or empty");
        }
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/admin/databases/orchestrator?name=" . rawurlencode($this->databaseName);
        $url .= "&node=" . rawurlencode($this->node);

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::DELETE);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
