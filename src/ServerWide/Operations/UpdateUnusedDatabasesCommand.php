<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\RaftIdGenerator;

class UpdateUnusedDatabasesCommand extends VoidRavenCommand implements RaftCommandInterface
{
    private string $database;
    private array $databaseIds;
    private bool $validate;

    public function __construct(string $database, array $databaseIds, bool $validate)
    {
        parent::__construct();

        $this->database = $database;
        $this->databaseIds = $databaseIds;
        $this->validate = $validate;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/admin/databases/unused-ids?name=" . urlencode($this->database);
        if ($this->validate) {
            $url .= "&validate=true";
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => [
                'DatabaseIds' => $this->databaseIds,
                'Validate' => $this->validate,
            ],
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
