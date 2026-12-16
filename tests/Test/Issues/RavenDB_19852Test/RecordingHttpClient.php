<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19852Test;

use RavenDB\Http\HttpClientInterface;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\HttpResponseInterface;

class RecordingHttpClient implements HttpClientInterface
{
    public array $responseEncodings = [];

    public function __construct(private HttpClientInterface $inner)
    {
    }

    public function execute(HttpRequestInterface $request): HttpResponseInterface
    {
        $response = $this->inner->execute($request);
        $this->responseEncodings[$request->getUrl()] = $response->getHeaders()['content-encoding'][0] ?? null;
        return $response;
    }
}
