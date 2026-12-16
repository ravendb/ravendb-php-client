<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\Operations\ModifyOngoingTaskResult;
use RavenDB\Utils\RaftIdGenerator;

class UpdateExternalReplicationCommand extends RavenCommand implements RaftCommandInterface
{
    private ExternalReplication $newWatcher;

    public function __construct(?ExternalReplication $newWatcher)
    {
        parent::__construct(ModifyOngoingTaskResult::class);

        if ($newWatcher === null) {
            throw new IllegalArgumentException("NewWatcher cannot be null");
        }

        $this->newWatcher = $newWatcher;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/tasks/external-replication";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => ['Watcher' => $this->newWatcher->toJson()],
            'headers' => ['Content-Type' => 'application/json'],
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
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
