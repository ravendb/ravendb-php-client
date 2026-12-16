<?php

namespace RavenDB\ServerWide\Operations\Configuration;

use RavenDB\Documents\Operations\Configuration\ClientConfiguration;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetServerWideClientConfigurationCommand extends RavenCommand
{
    public function __construct()
    {
        parent::__construct(ClientConfiguration::class);
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/configuration/client";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if (empty($response)) {
            return;
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
