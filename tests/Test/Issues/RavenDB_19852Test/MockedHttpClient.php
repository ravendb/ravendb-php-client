<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19852Test;

use RavenDB\Http\Adapter\HttpClient;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface as SymfonyHttpClientInterface;

class MockedHttpClient extends HttpClient
{
    public array $sentOptions = [];

    protected function getClient(): SymfonyHttpClientInterface
    {
        return new MockHttpClient(function (string $method, string $url, array $options) {
            $this->sentOptions = $options;
            return new MockResponse('{}');
        });
    }
}
