<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\RaftIdGenerator;

class DeleteSubscriptionCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $name;
    private string $raftUniqueRequestId;

    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;
        $this->raftUniqueRequestId = RaftIdGenerator::newId();
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/subscriptions?taskName=" . urlencode($this->name);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::DELETE);
    }

    public function getRaftUniqueRequestId(): string
    {
        return $this->raftUniqueRequestId;
    }
}
