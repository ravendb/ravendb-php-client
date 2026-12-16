<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Documents\Subscriptions\SubscriptionState;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetSubscriptionStateCommand extends RavenCommand
{
    private string $subscriptionName;

    public function __construct(string $subscriptionName)
    {
        parent::__construct(SubscriptionState::class);

        $this->subscriptionName = $subscriptionName;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase()
            . "/subscriptions/state?name=" . urlencode($this->subscriptionName);
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->throwInvalidResponse();
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
