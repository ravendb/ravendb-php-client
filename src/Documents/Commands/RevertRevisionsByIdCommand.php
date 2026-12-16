<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;

class RevertRevisionsByIdCommand extends VoidRavenCommand
{
    private array $idToChangeVector;

    public function __construct(array $idToChangeVector)
    {
        parent::__construct();
        $this->idToChangeVector = $idToChangeVector;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/revisions/revert/docs";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => [
                'IdToChangeVector' => $this->idToChangeVector,
            ],
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }
}
