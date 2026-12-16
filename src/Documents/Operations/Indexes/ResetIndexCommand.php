<?php

namespace RavenDB\Documents\Operations\Indexes;

use RavenDB\Documents\Indexes\IndexResetMode;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\UrlUtils;

class ResetIndexCommand extends VoidRavenCommand
{
    private ?string $indexName = null;
    private ?IndexResetMode $indexResetMode = null;

    public function __construct(?string $indexName = null, ?IndexResetMode $indexResetMode = null)
    {
        parent::__construct();

        if ($indexName == null) {
            throw new IllegalArgumentException("Index name cannot be null");
        }
        $this->indexName = $indexName;
        $this->indexResetMode = $indexResetMode;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/indexes?name=" . UrlUtils::escapeDataString($this->indexName);

        if ($this->indexResetMode != null) {
            $url .= "&mode=" . $this->indexResetMode->getValue();
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::RESET);
    }
}
