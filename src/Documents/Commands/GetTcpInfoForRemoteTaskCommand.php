<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\Commands\TcpConnectionInfo;
use RavenDB\Type\Duration;

class GetTcpInfoForRemoteTaskCommand extends RavenCommand
{
    private ?ServerNode $requestedNode = null;

    public function __construct(
        private readonly string $tag,
        private readonly string $remoteDatabase,
        private readonly string $remoteTask,
        private readonly bool   $verifyDatabase = false
    )
    {
        parent::__construct(TcpConnectionInfo::class);
        $this->timeout = Duration::ofSeconds(15);
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/info/remote-task/tcp?"
            . "database=" . rawurlencode($this->remoteDatabase)
            . "&remote-task=" . rawurlencode($this->remoteTask)
            . "&tag=" . rawurlencode($this->tag);

        if ($this->verifyDatabase) {
            $url .= "&verify-database=true";
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $this->requestedNode = $serverNode;
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::GET);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, TcpConnectionInfo::class, 'json');
    }

    public function getRequestedNode(): ?ServerNode
    {
        return $this->requestedNode;
    }
}
