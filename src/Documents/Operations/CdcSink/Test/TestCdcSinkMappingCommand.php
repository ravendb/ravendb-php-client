<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class TestCdcSinkMappingCommand extends RavenCommand
{
    private TestCdcSinkMappingRequest $request;

    public function __construct(?TestCdcSinkMappingRequest $request)
    {
        parent::__construct(TestCdcSinkMappingResult::class);

        if ($request === null) {
            throw new IllegalArgumentException("Request cannot be null");
        }

        $this->request = $request;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/admin/cdc-sink/test";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->getMapper()->normalize($this->request),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
