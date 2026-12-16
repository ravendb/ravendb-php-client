<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\ServerWide\DatabaseTopology;
use RavenDB\Utils\RaftIdGenerator;

class ModifyDatabaseTopologyCommand extends RavenCommand implements RaftCommandInterface
{
    private string $databaseName;
    private DatabaseTopology $databaseTopology;

    public function __construct(?DocumentConventions $conventions, ?string $databaseName, DatabaseTopology $databaseTopology)
    {
        parent::__construct(ModifyDatabaseTopologyResult::class);

        if ($conventions == null) {
            throw new IllegalArgumentException("Conventions cannot be null");
        }
        if ($databaseName == null) {
            throw new IllegalArgumentException("DatabaseName cannot be null");
        }

        $this->databaseName = $databaseName;
        $this->databaseTopology = $databaseTopology;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/databases/topology/modify?name=" . urlencode($this->databaseName);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->getMapper()->normalize($this->databaseTopology, 'json'),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
