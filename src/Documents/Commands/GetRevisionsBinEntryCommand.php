<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Type\ExtendedArrayObject;
use RavenDB\Utils\StringBuilder;

class GetRevisionsBinEntryCommand extends RavenCommand
{
    private int $start;
    private ?int $pageSize;
    private ?string $continuationToken;

    public function __construct(int $start = 0, ?int $pageSize = null, ?string $continuationToken = null)
    {
        parent::__construct(null);
        $this->start = $start;
        $this->pageSize = $pageSize;
        $this->continuationToken = $continuationToken;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $path = new StringBuilder($serverNode->getUrl());
        $path
            ->append("/databases/")
            ->append($serverNode->getDatabase())
            ->append("/revisions/bin?&start=")
            ->append($this->start);

        if ($this->pageSize != null) {
            $path->append("&pageSize=")
                ->append($this->pageSize);
        }

        if (!empty($this->continuationToken)) {
            $path->append("&continuationToken=")
                ->append($this->continuationToken);
        }

        return $path->__toString();
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = json_decode($response, true);
    }

    public function isReadRequest(): bool
    {
        return true;
    }
}
