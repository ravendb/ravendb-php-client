<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\RaftIdGenerator;

class AddDatabaseShardCommand extends RavenCommand implements RaftCommandInterface
{
    public function __construct(
        private readonly string $databaseName,
        private readonly ?int $shardNumber = null,
        private readonly ?array $nodes = null,
        private readonly ?int $replicationFactor = null,
        private readonly ?bool $dynamicNodeDistribution = null
    ) {
        parent::__construct(AddDatabaseShardResult::class);

        if (empty($databaseName)) {
            throw new IllegalArgumentException("DatabaseName cannot be null or empty");
        }
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/admin/databases/shard?name=" . rawurlencode($this->databaseName);

        if ($this->shardNumber !== null) {
            $url .= "&shardNumber=" . $this->shardNumber;
        }
        if ($this->replicationFactor !== null) {
            $url .= "&replicationFactor=" . $this->replicationFactor;
        }
        if ($this->dynamicNodeDistribution !== null) {
            $url .= "&dynamicNodeDistribution=" . ($this->dynamicNodeDistribution ? "true" : "false");
        }
        foreach ($this->nodes ?? [] as $node) {
            $url .= "&node=" . rawurlencode($node);
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::PUT);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
