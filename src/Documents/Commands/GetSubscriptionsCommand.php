<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Documents\Subscriptions\SubscriptionState;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;

class GetSubscriptionsCommand extends RavenCommand
{
    private int $start;
    private int $pageSize;

    public function __construct(int $start, int $pageSize)
    {
        parent::__construct(null);

        $this->start = $start;
        $this->pageSize = $pageSize;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase()
            . "/subscriptions?start=" . $this->start . "&pageSize=" . $this->pageSize;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            $this->result = null;
            return;
        }

        $results = json_decode($response, true)['Results'] ?? [];
        $this->result = array_map(
            fn(array $state) => $this->getMapper()->denormalize($state, SubscriptionState::class),
            $results
        );
    }
}
