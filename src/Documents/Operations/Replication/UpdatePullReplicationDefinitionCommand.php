<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\Operations\ModifyOngoingTaskResult;
use RavenDB\Utils\RaftIdGenerator;

class UpdatePullReplicationDefinitionCommand extends RavenCommand implements RaftCommandInterface
{
    private PullReplicationDefinition $pullReplicationDefinition;

    public function __construct(PullReplicationDefinition $pullReplicationDefinition)
    {
        parent::__construct(ModifyOngoingTaskResult::class);

        $this->pullReplicationDefinition = $pullReplicationDefinition;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/tasks/pull-replication/hub";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->pullReplicationDefinition->toJson(),
            'headers' => ['Content-Type' => 'application/json'],
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::PUT, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            self::throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, ModifyOngoingTaskResult::class, 'json');
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
