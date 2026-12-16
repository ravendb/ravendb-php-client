<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Documents\Queries\IndexQuery;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Extensions\JsonExtensions;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\UrlUtils;

class QueryStreamCommand extends RavenCommand
{
    use StreamCommandTrait;

    private DocumentConventions $conventions;
    private IndexQuery $indexQuery;
    private ?string $format;

    public function __construct(?DocumentConventions $conventions, ?IndexQuery $query, ?string $format = null)
    {
        parent::__construct();

        if ($conventions === null) {
            throw new IllegalArgumentException('Conventions cannot be null');
        }
        if ($query === null) {
            throw new IllegalArgumentException('Query cannot be null');
        }

        $this->conventions = $conventions;
        $this->indexQuery = $query;
        $this->format = $format;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . '/databases/' . $serverNode->getDatabase() . '/streams/queries';
        return $this->format === null ? $url : $url . '?format=' . urlencode($this->format);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => JsonExtensions::writeIndexQuery($this->conventions, $this->indexQuery),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }
}
