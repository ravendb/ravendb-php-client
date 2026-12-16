<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\RaftIdGenerator;

class SetDatabaseDynamicDistributionCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $databaseName;
    private bool $allowDynamicDistribution;

    public function __construct(string $databaseName, bool $allowDynamicDistribution)
    {
        parent::__construct();

        $this->databaseName = $databaseName;
        $this->allowDynamicDistribution = $allowDynamicDistribution;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/databases/dynamic-node-distribution?name=" . urlencode($this->databaseName)
            . "&enable=" . ($this->allowDynamicDistribution ? "true" : "false");
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST);
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
