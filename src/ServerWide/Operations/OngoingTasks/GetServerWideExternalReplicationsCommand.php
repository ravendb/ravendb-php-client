<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Documents\Operations\OngoingTasks\OngoingTaskType;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetServerWideExternalReplicationsCommand extends RavenCommand
{
    public function __construct()
    {
        parent::__construct(ServerWideExternalReplicationArray::class);
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/admin/configuration/server-wide/tasks?type=' . OngoingTaskType::REPLICATION;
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

        $this->result = new ServerWideExternalReplicationArray();
        foreach (json_decode($response, true)['Results'] ?? [] as $item) {
            $this->result->append($this->getMapper()->denormalize($item, ServerWideExternalReplication::class));
        }
    }
}
