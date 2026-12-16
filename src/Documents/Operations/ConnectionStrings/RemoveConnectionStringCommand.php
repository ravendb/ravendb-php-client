<?php

namespace RavenDB\Documents\Operations\ConnectionStrings;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\RaftIdGenerator;

class RemoveConnectionStringCommand extends RavenCommand implements RaftCommandInterface
{
    private ConnectionString $connectionString;

    public function __construct(?ConnectionString $connectionString)
    {
        parent::__construct(RemoveConnectionStringResult::class);

        if ($connectionString == null) {
            throw new IllegalArgumentException("ConnectionString cannot be null");
        }

        $this->connectionString = $connectionString;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase()
            . "/admin/connection-strings?connectionString=" . rawurlencode($this->connectionString->getName())
            . "&type=" . $this->connectionString->getType();
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::DELETE);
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
