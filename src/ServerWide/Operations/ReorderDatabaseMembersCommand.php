<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\RaftIdGenerator;
use RavenDB\Utils\StringUtils;

class ReorderDatabaseMembersCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $databaseName;
    private ReorderDatabaseMembersOperationParameters $parameters;

    public function __construct(?DocumentConventions $conventions, ?string $databaseName, ReorderDatabaseMembersOperationParameters $parameters)
    {
        parent::__construct();

        if (StringUtils::isEmpty($databaseName)) {
            throw new IllegalArgumentException("DatabaseName cannot be null");
        }
        if ($conventions == null) {
            throw new IllegalArgumentException("Conventions cannot be null");
        }

        $this->databaseName = $databaseName;
        $this->parameters = $parameters;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/databases/reorder?name=" . urlencode($this->databaseName);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->getMapper()->normalize($this->parameters, 'json'),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
