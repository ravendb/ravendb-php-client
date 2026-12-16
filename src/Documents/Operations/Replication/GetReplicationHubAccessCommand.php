<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetReplicationHubAccessCommand extends RavenCommand
{
    private string $hubName;
    private int $start;
    private int $pageSize;

    public function __construct(?string $hubName, int $start = 0, int $pageSize = 25)
    {
        parent::__construct(DetailedReplicationHubAccessArray::class);

        if ($hubName === null || trim($hubName) === '') {
            throw new IllegalArgumentException("Value cannot be null or whitespace: hubName");
        }

        $this->hubName = $hubName;
        $this->start = $start;
        $this->pageSize = $pageSize;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase()
            . "/admin/tasks/pull-replication/hub/access?name=" . rawurlencode($this->hubName)
            . "&start=" . $this->start . "&pageSize=" . $this->pageSize;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            self::throwInvalidResponse();
        }

        /** @var ReplicationHubAccessResult $result */
        $result = $this->getMapper()->deserialize($response, ReplicationHubAccessResult::class, 'json');
        $this->result = $result->getResults() ?? new DetailedReplicationHubAccessArray();
    }
}
