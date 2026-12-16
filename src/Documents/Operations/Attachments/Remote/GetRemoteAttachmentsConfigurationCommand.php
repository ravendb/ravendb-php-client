<?php

namespace RavenDB\Documents\Operations\Attachments\Remote;

use RavenDB\Documents\Attachments\RemoteAttachmentsConfiguration;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetRemoteAttachmentsConfigurationCommand extends RavenCommand
{
    public function __construct()
    {
        parent::__construct(RemoteAttachmentsConfiguration::class);
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/attachments/remote/config";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            return;
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
