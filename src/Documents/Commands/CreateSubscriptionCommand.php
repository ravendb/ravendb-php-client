<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Documents\Subscriptions\CreateSubscriptionResult;
use RavenDB\Documents\Subscriptions\SubscriptionCreationOptions;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\RaftIdGenerator;

class CreateSubscriptionCommand extends RavenCommand implements RaftCommandInterface
{
    private SubscriptionCreationOptions $options;
    private ?string $id;
    private string $raftUniqueRequestId;

    public function __construct(SubscriptionCreationOptions $options, ?string $id = null)
    {
        parent::__construct(CreateSubscriptionResult::class);

        $this->options = $options;
        $this->id = $id;
        $this->raftUniqueRequestId = RaftIdGenerator::newId();
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/subscriptions";

        if ($this->id !== null) {
            $url .= "?id=" . urlencode($this->id);
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->options->toRequestBody(),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::PUT, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }

    public function getRaftUniqueRequestId(): string
    {
        return $this->raftUniqueRequestId;
    }
}
