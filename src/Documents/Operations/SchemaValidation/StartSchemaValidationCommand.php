<?php

namespace RavenDB\Documents\Operations\SchemaValidation;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\RaftIdGenerator;

class StartSchemaValidationCommand extends RavenCommand implements RaftCommandInterface
{
    private StartSchemaValidationParameters $parameters;
    private ?int $operationId;

    public function __construct(StartSchemaValidationParameters $parameters, ?int $operationId = null)
    {
        parent::__construct(StartValidateSchemaOperationResult::class);

        $this->parameters = $parameters;
        $this->operationId = $operationId;
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/schema-validation/validate";

        if ($this->operationId !== null) {
            $url .= "?operationId=" . $this->operationId;
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->getMapper()->normalize($this->parameters),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            self::throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->getResultClass(), 'json');
    }

    public function getRaftUniqueRequestId(): string
    {
        return RaftIdGenerator::newId();
    }
}
