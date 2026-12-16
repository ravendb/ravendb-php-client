<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class StreamCommand extends RavenCommand
{
    use StreamCommandTrait;

    private string $url;

    public function __construct(?string $url)
    {
        parent::__construct();

        if ($url === null) {
            throw new IllegalArgumentException('Url cannot be null');
        }

        $this->url = $url;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/databases/' . $serverNode->getDatabase() . '/' . $this->url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }
}
