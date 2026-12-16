<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19852Test;

use RavenDB\Documents\DocumentStore;
use RavenDB\Http\Adapter\HttpClient;
use RavenDB\Http\HttpCompressionAlgorithm;
use RavenDB\Http\HttpRequest;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19852Test extends RemoteTestBase
{
    private bool $useHttpDecompression = true;
    /** @var RecordingHttpClient[] */
    private array $httpClients = [];

    protected function customizeStore(DocumentStore &$store): void
    {
        $conventions = $store->getConventions();
        $conventions->setUseHttpDecompression($this->useHttpDecompression);
        $conventions->setCreateHttpClient(function (array $clientOptions) use ($conventions) {
            return $this->httpClients[] = new RecordingHttpClient(new HttpClient(
                $clientOptions,
                $conventions->getHttpCompressionAlgorithm(),
                $conventions->isUseHttpDecompression()
            ));
        });
    }

    public function testResponseFromMultiGetIsCompressed(): void
    {
        $store = $this->getDocumentStore();
        try {
            $algorithm = $store->getConventions()->getHttpCompressionAlgorithm();
            $this->assertEquals(HttpCompressionAlgorithm::Gzip, $algorithm);

            $this->storeAndLazyLoad($store);

            $this->assertEquals('gzip', $this->multiGetResponseEncoding());
        } finally {
            $store->close();
        }
    }

    public function testResponseIsNotCompressedWhenDecompressionIsDisabled(): void
    {
        $this->useHttpDecompression = false;
        $store = $this->getDocumentStore();
        try {
            $this->storeAndLazyLoad($store);

            $this->assertNull($this->multiGetResponseEncoding());
        } finally {
            $store->close();
        }
    }

    public function testRequestBodyIsCompressed(): void
    {
        $client = new MockedHttpClient([], HttpCompressionAlgorithm::Gzip);
        $request = new HttpRequest('http://localhost/databases/db/docs', HttpRequest::PUT, ['body' => '{"Name":"a"}']);

        $client->execute($request);

        $this->assertContains('Content-Encoding: gzip', $client->sentOptions['headers']);
        $this->assertEquals('{"Name":"a"}', gzdecode($client->sentOptions['body']));
    }

    private function storeAndLazyLoad(DocumentStore $store): void
    {
        $session = $store->openSession();
        try {
            $company = new Company();
            $company->setName(str_repeat('a', 10));
            $session->store($company, 'doc/1');
            $session->store(new Company(), 'doc/2');
            $session->saveChanges();
        } finally {
            $session->close();
        }

        $session = $store->openSession();
        try {
            $lazy1 = $session->advanced()->lazily()->load(Company::class, 'doc/1');
            $lazy2 = $session->advanced()->lazily()->load(Company::class, 'doc/2');
            $session->advanced()->eagerly()->executeAllPendingLazyOperations();

            $this->assertEquals(str_repeat('a', 10), $lazy1->getValue()->getName());
            $this->assertNotNull($lazy2->getValue());
        } finally {
            $session->close();
        }
    }

    private function multiGetResponseEncoding(): ?string
    {
        foreach ($this->httpClients as $httpClient) {
            foreach ($httpClient->responseEncodings as $url => $encoding) {
                if (str_contains($url, '/multi_get')) {
                    return $encoding;
                }
            }
        }

        $this->fail('No multi_get request was sent');
    }
}
