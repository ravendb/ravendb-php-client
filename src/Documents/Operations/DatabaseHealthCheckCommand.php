<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Type\Duration;

class DatabaseHealthCheckCommand extends VoidRavenCommand
{
    public function __construct()
    {
        parent::__construct();
        $this->timeout = Duration::ofSeconds(15);
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/databases/' . $serverNode->getDatabase() . '/healthcheck';
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::GET);
    }
}
