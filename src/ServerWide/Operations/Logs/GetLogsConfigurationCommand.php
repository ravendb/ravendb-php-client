<?php

namespace RavenDB\ServerWide\Operations\Logs;

use RavenDB\Constants\Headers;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetLogsConfigurationCommand extends RavenCommand
{
    // shortcut: 7.x servers reject this endpoint for clients below 6.2 while the client declares 5.4.0, drop once RequestExecutor::CLIENT_VERSION is bumped
    public const CLIENT_API_VERSION = '6.2.0';

    public function __construct()
    {
        parent::__construct(GetLogsConfigurationResult::class);
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/admin/logs/configuration";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::GET, ['headers' => [Headers::CLIENT_VERSION => self::CLIENT_API_VERSION]]);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
