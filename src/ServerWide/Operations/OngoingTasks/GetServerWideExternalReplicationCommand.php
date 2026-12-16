<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetServerWideExternalReplicationCommand extends RavenCommand
{
    private string $name;

    public function __construct(?string $name)
    {
        parent::__construct(ServerWideExternalReplication::class);

        if ($name === null) {
            throw new IllegalArgumentException("Name cannot be null");
        }

        $this->name = $name;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/admin/configuration/server-wide/tasks?type=' . OngoingTaskType::REPLICATION
            . '&name=' . rawurlencode($this->name);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::GET);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            return;
        }

        $results = json_decode($response, true)['Results'] ?? [];
        if (count($results) == 0) {
            return;
        }
        if (count($results) > 1) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->denormalize($results[0], ServerWideExternalReplication::class);
    }
}
