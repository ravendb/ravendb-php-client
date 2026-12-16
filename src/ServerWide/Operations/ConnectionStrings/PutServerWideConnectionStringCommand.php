<?php

namespace RavenDB\ServerWide\Operations\ConnectionStrings;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\RaftIdGenerator;

class PutServerWideConnectionStringCommand extends RavenCommand implements RaftCommandInterface
{
    private ServerWideConnectionString $connectionString;

    public function __construct(?ServerWideConnectionString $connectionString)
    {
        parent::__construct(PutServerWideConnectionStringResult::class);

        if ($connectionString === null) {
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
        return $serverNode->getUrl() . '/admin/configuration/server-wide/connection-strings';
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $json = $this->getMapper()->normalize($this->connectionString->getConnectionString());
        $json['Type'] = $this->connectionString->getType()->getValue();
        $json['ExcludedDatabases'] = $this->connectionString->getExcludedDatabases();

        $options = [
            'json' => $json,
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::PUT, $options);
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
