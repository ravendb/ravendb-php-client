<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use DateTimeInterface;
use RavenDB\Exceptions\IllegalArgumentException;
use Symfony\Component\Serializer\Attribute\SerializedName;

class GetConversationMessagesOptions
{
    #[SerializedName("ConversationId")]
    private ?string $conversationId = null;

    #[SerializedName("Before")]
    private ?DateTimeInterface $before = null;

    #[SerializedName("After")]
    private ?DateTimeInterface $after = null;

    #[SerializedName("PageSize")]
    private int $pageSize = 2147483647;

    #[SerializedName("DetailLevel")]
    private ?AiConversationDetailLevel $detailLevel = null;

    public function __construct(?string $conversationId = null)
    {
        $this->conversationId = $conversationId;
        $this->detailLevel = AiConversationDetailLevel::simple();
    }

    public function validate(): void
    {
        if ($this->conversationId === null || $this->conversationId === '') {
            throw new IllegalArgumentException("ConversationId cannot be null or empty");
        }
        if ($this->before !== null && $this->after !== null) {
            throw new IllegalArgumentException("Before and After cannot both be specified.");
        }
        if ($this->pageSize <= 0) {
            throw new IllegalArgumentException("PageSize must be greater than 0.");
        }
    }

    public function getConversationId(): ?string
    {
        return $this->conversationId;
    }

    public function setConversationId(?string $conversationId): void
    {
        $this->conversationId = $conversationId;
    }

    public function getBefore(): ?DateTimeInterface
    {
        return $this->before;
    }

    public function setBefore(?DateTimeInterface $before): void
    {
        $this->before = $before;
    }

    public function getAfter(): ?DateTimeInterface
    {
        return $this->after;
    }

    public function setAfter(?DateTimeInterface $after): void
    {
        $this->after = $after;
    }

    public function getPageSize(): int
    {
        return $this->pageSize;
    }

    public function setPageSize(int $pageSize): void
    {
        $this->pageSize = $pageSize;
    }

    public function getDetailLevel(): ?AiConversationDetailLevel
    {
        return $this->detailLevel;
    }

    public function setDetailLevel(?AiConversationDetailLevel $detailLevel): void
    {
        $this->detailLevel = $detailLevel;
    }
}
