<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;

class KillOperationCommand extends VoidRavenCommand
{
    private int $id;

    public function __construct(int $id, ?string $nodeTag = null)
    {
        parent::__construct();

        $this->id = $id;
        $this->selectedNodeTag = $nodeTag;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/databases/' . $serverNode->getDatabase() . '/operations/kill?id=' . $this->id;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST);
    }
}
