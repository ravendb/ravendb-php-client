<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Documents\Conventions\DocumentConventions;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\UrlUtils;

class JsonPatchCommand extends RavenCommand
{
    private DocumentConventions $conventions;
    private ?string $id;
    private ?JsonPatchDocument $jsonPatchDocument;

    public function __construct(?DocumentConventions $conventions, ?string $id, ?JsonPatchDocument $jsonPatchDocument)
    {
        parent::__construct(JsonPatchResult::class);

        if ($conventions == null) {
            throw new IllegalArgumentException("Conventions cannot be null");
        }

        $this->conventions = $conventions;
        $this->id = $id;
        $this->jsonPatchDocument = $jsonPatchDocument;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/json-patch?id=" . UrlUtils::escapeDataString($this->id);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => [
                'Operations' => $this->jsonPatchDocument->serialize($this->conventions->getEntityMapper()),
            ],
            'headers' => [
                'Content-Type' => 'application/json',
            ],
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::PATCH, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            return;
        }

        $this->result = $this->getMapper()->deserialize($response, $this->getResultClass(), 'json');
    }
}
