<?php

namespace RavenDB\ServerWide\Commands;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;

class PutSecretKeyCommand extends VoidRavenCommand
{
    public function __construct(
        private readonly string $name,
        private readonly string $base64Key,
        private readonly bool $overwrite = false
    ) {
        parent::__construct();
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/admin/secrets?name=" . urlencode($this->name);
        if ($this->overwrite) {
            $url .= "&overwrite=true";
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, ['body' => $this->base64Key]);
    }
}
