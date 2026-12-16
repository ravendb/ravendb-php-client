<?php

namespace RavenDB\Documents\Operations\Indexes;

use RavenDB\Documents\Indexes\IndexPerformanceStatsArray;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\UrlUtils;

class GetIndexPerformanceStatisticsCommand extends RavenCommand
{
    private ?array $indexNames;

    public function __construct(?array $indexNames = null)
    {
        parent::__construct(IndexPerformanceStatsArray::class);

        $this->indexNames = $indexNames;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/indexes/performance";

        if (!empty($this->indexNames)) {
            $url .= "?";
            foreach ($this->indexNames as $indexName) {
                $url .= "&name=" . UrlUtils::escapeDataString($indexName);
            }
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        $responseData = $response == null ? null : json_decode($response, true);
        if (!is_array($responseData) || !array_key_exists('Results', $responseData)) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->denormalize($responseData['Results'], $this->getResultClass());
    }
}
