<?php

namespace RavenDB\Documents\Commands;

use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\ServerNode;
use RavenDB\Http\VoidRavenCommand;
use RavenDB\Utils\StringUtils;

class DropSubscriptionConnectionCommand extends VoidRavenCommand
{
    private ?string $name;
    private ?string $workerId;
    private ?int $subscriptionTaskId;

    public function __construct(?string $name, ?string $workerId = null, ?int $subscriptionTaskId = null)
    {
        parent::__construct();

        if ($workerId !== null && StringUtils::isEmpty($workerId)) {
            throw new IllegalArgumentException("workerId can't be null or empty");
        }

        $this->name = $name;
        $this->workerId = $workerId;
        $this->subscriptionTaskId = $subscriptionTaskId;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/subscriptions/drop";

        if (StringUtils::isNotEmpty($this->name) && $this->subscriptionTaskId !== null) {
            $url .= "?name=" . urlencode($this->name) . "&id=" . $this->subscriptionTaskId;
        } elseif (StringUtils::isNotEmpty($this->name)) {
            $url .= "?name=" . urlencode($this->name);
        } else {
            $url .= "?id=" . $this->subscriptionTaskId;
        }

        if (StringUtils::isNotEmpty($this->workerId)) {
            $url .= "&workerId=" . urlencode($this->workerId);
        }

        return $url;
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode), HttpRequest::POST);
    }
}
