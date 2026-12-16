<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Documents\Subscriptions\SubscriptionUpdateOptions;
use RavenDB\Documents\Subscriptions\UpdateSubscriptionResult;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RaftCommandInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Utils\RaftIdGenerator;

class UpdateSubscriptionCommand extends RavenCommand implements RaftCommandInterface
{
    private SubscriptionUpdateOptions $options;
    private string $raftUniqueRequestId;

    public function __construct(SubscriptionUpdateOptions $options)
    {
        parent::__construct(UpdateSubscriptionResult::class);

        $this->options = $options;
        $this->raftUniqueRequestId = RaftIdGenerator::newId();
    }

    public function isReadRequest(): bool
    {
        return false;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        return $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/subscriptions/update";
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        $options = [
            'json' => $this->options->toRequestBody(),
            'headers' => [
                'Content-Type' => 'application/json'
            ]
        ];

        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST, $options);
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($fromCache) {
            $result = new UpdateSubscriptionResult();
            $result->setName($this->options->getName());
            $this->result = $result;
            return;
        }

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
