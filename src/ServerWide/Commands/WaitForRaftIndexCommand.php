<?php

namespace RavenDB\ServerWide\Commands;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;

class WaitForRaftIndexCommand extends VoidRavenCommand
{
    public function __construct(private readonly int $index, ?string $nodeTag = null)
    {
        parent::__construct();
        $this->selectedNodeTag = $nodeTag;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/rachis/waitfor?index=" . $this->index;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }
}
