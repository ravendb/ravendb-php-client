<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Http\HttpCache;
use RavenDB\Http\HttpClientInterface;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponse;
use RavenDB\Http\HttpResponseInterface;
use RavenDB\Http\RavenCommandResponseType;
use RavenDB\Http\ResponseDisposeHandling;
use RavenDB\Http\StreamedHttpResponse;

trait StreamCommandTrait
{
    public function isReadRequest(): bool
    {
        return true;
    }

    public function getResponseType(): RavenCommandResponseType
    {
        return RavenCommandResponseType::empty();
    }

    public function send(HttpClientInterface $client, HttpRequestInterface $request): HttpResponseInterface
    {
        return $client->stream($request);
    }

    public function processResponse(?HttpCache $cache, ?HttpResponse $response, string $url): ResponseDisposeHandling
    {
        /** @var StreamedHttpResponse $response */
        $this->result = new StreamResultResponse($response);
        return ResponseDisposeHandling::manually();
    }

    public function getResult(): ?StreamResultResponse
    {
        return $this->result;
    }
}
