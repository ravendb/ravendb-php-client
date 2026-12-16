<?php

namespace RavenDB\ServerWide\Commands;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Type\Duration;

class GetNodeInfoCommand extends RavenCommand
{
    public function __construct(?Duration $timeout = null)
    {
        parent::__construct(NodeInfo::class);
        $this->timeout = $timeout;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/cluster/node-info";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            return;
        }

        $this->result = $this->getMapper()->deserialize($response, NodeInfo::class, 'json');
    }
}
