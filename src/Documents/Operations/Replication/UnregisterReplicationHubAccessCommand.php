<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\RaftIdGenerator;

class UnregisterReplicationHubAccessCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $hubName;
    private string $thumbprint;

    public function __construct(string $hubName, string $thumbprint)
    {
        parent::__construct();

        $this->hubName = $hubName;
        $this->thumbprint = $thumbprint;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase()
            . "/admin/tasks/pull-replication/hub/access?name=" . rawurlencode($this->hubName)
            . "&thumbprint=" . rawurlencode($this->thumbprint);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::DELETE);
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
