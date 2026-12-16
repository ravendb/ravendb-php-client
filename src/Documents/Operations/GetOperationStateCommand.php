<?php

namespace RavenDB\Documents\Operations;

use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Type\Duration;

class GetOperationStateCommand extends RavenCommand
{
    private int $id;

    public function __construct(int $id, ?string $nodeTag = null)
    {
        parent::__construct(null);

        $this->id = $id;
        $this->selectedNodeTag = $nodeTag;
        $this->timeout = Duration::ofSeconds(15);
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/operations/state?id=" . $this->id;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            return;
        }

        $this->result = OperationState::fromArray(json_decode($response, true));
    }
}
