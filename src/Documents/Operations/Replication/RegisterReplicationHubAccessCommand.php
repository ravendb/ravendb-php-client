<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Constants\HttpStatusCode;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Exceptions\ReplicationHubNotFoundException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponseInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommandResponseType;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\RaftIdGenerator;

class RegisterReplicationHubAccessCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $hubName;
    private ReplicationHubAccess $access;

    public function __construct(?string $hubName, ?ReplicationHubAccess $access)
    {
        parent::__construct();

        if ($hubName === null || trim($hubName) === '') {
            throw new IllegalArgumentException("Value cannot be null or whitespace: hubName");
        }

        if ($access === null) {
            throw new IllegalArgumentException("Access cannot be null");
        }

        $this->hubName = $hubName;
        $this->access = $access;
        $this->responseType = RavenCommandResponseType::raw();
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase()
            . "/admin/tasks/pull-replication/hub/access?name=" . rawurlencode($this->hubName);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $this->access->setAllowedHubToSinkPaths(
            PullReplicationPathFilterUtils::normalizeAndValidate($this->access->getAllowedHubToSinkPaths(), $this->access->getName())
        );
        $this->access->setAllowedSinkToHubPaths(
            PullReplicationPathFilterUtils::normalizeAndValidate($this->access->getAllowedSinkToHubPaths(), $this->access->getName())
        );

        $options = [
            'json' => $this->access->toJson(),
            'headers' => ['Content-Type' => 'application/json'],
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::PUT, $options);
    }

    public function setResponseRaw(HttpResponseInterface $response): void
    {
        if ($response->getStatusCode() == HttpStatusCode::NOT_FOUND) {
            throw new ReplicationHubNotFoundException(
                "The replication hub " . $this->hubName . " was not found on the database. Did you forget to define it first?"
            );
        }
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
