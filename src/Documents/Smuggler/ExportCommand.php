<?php

namespace RavenDB\Documents\Smuggler;

use Closure;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponseInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\RavenCommandResponseType;
use RavenDB\Http\ServerNode;

class ExportCommand extends RavenCommand
{
    private DatabaseSmugglerExportOptions $options;
    private Closure $handleResponse;
    private int $operationId;

    /**
     * @param Closure(string): void $handleResponse receives the whole export dump
     */
    public function __construct(DatabaseSmugglerExportOptions $options, Closure $handleResponse, int $operationId, ?string $nodeTag)
    {
        parent::__construct();

        $this->options = $options;
        $this->handleResponse = $handleResponse;
        $this->operationId = $operationId;
        $this->selectedNodeTag = $nodeTag;
        $this->responseType = RavenCommandResponseType::raw();
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . '/databases/' . $serverNode->getDatabase() . '/smuggler/export?operationId=' . $this->operationId;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => json_encode($this->options->toRequestBody(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    public function setResponseRaw(HttpResponseInterface $response): void
    {
        // shortcut: the HTTP layer buffers the whole response, so the dump is held in memory; stream it once responses can be streamed
        ($this->handleResponse)($response->getContent());
    }
}
