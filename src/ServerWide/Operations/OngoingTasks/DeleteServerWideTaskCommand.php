<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\RaftIdGenerator;

class DeleteServerWideTaskCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $name;
    private OngoingTaskType $type;

    public function __construct(?string $name, OngoingTaskType $type)
    {
        parent::__construct();

        if ($name === null) {
            throw new IllegalArgumentException("Name cannot be null");
        }

        $this->name = $name;
        $this->type = $type;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/admin/configuration/server-wide/task?type=' . $this->type->getValue()
            . '&name=' . rawurlencode($this->name);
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
