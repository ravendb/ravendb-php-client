<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use RavenDB\Http\HttpRequest;
use RavenDB\Http\HttpRequestInterface;
use RavenDB\Http\RavenCommand;
use RavenDB\Http\ServerNode;
use RavenDB\Primitives\NetISO8601Utils;

class GetConversationMessagesCommand extends RavenCommand
{
    private GetConversationMessagesOptions $parameters;

    public function __construct(GetConversationMessagesOptions $parameters)
    {
        parent::__construct(AiConversationMessagesResult::class);

        $this->parameters = $parameters;
    }

    public function isReadRequest(): bool
    {
        return true;
    }

    public function createUrl(ServerNode $serverNode): string
    {
        $url = $serverNode->getUrl() . "/databases/" . $serverNode->getDatabase() . "/ai/agent/conversation/messages"
            . "?conversationId=" . rawurlencode($this->parameters->getConversationId());

        if ($this->parameters->getBefore() !== null) {
            $url .= "&before=" . rawurlencode(self::formatUtc($this->parameters->getBefore()));
        }

        if ($this->parameters->getAfter() !== null) {
            $url .= "&after=" . rawurlencode(self::formatUtc($this->parameters->getAfter()));
        }

        $url .= "&pageSize=" . $this->parameters->getPageSize();
        $url .= "&detailLevel=" . $this->parameters->getDetailLevel();

        return $url;
    }

    private static function formatUtc(DateTimeInterface $date): string
    {
        return NetISO8601Utils::format(DateTimeImmutable::createFromInterface($date)->setTimezone(new DateTimeZone('UTC')));
    }

    public function createRequest(ServerNode $serverNode): HttpRequestInterface
    {
        return new HttpRequest($this->createUrl($serverNode));
    }

    public function setResponse(?string $response, bool $fromCache): void
    {
        if ($response == null) {
            return;
        }

        $this->result = $this->getMapper()->deserialize($response, $this->resultClass, 'json');
    }
}
