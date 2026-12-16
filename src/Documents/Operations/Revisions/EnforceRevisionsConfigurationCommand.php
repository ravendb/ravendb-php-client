<?php

namespace RavenDB\Documents\Operations\Revisions;

use RavenDB\Documents\Operations\OperationIdResult;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class EnforceRevisionsConfigurationCommand extends RavenCommand
{
    private EnforceRevisionsConfigurationOperationParameters $parameters;

    public function __construct(EnforceRevisionsConfigurationOperationParameters $parameters)
    {
        parent::__construct(OperationIdResult::class);
        $this->parameters = $parameters;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/revisions/config/enforce";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $this->selectedNodeTag = $this->parameters->nodeTagFor($serverNode->getDatabase());

        $options = [
            'json' => $this->getMapper()->normalize($this->parameters),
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

        $this->result = $this->getMapper()->deserialize($response, OperationIdResult::class, 'json');
    }
}
