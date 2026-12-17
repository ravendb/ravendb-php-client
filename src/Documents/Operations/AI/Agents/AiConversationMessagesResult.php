<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use DateTimeInterface;
use RavenDB\Documents\Operations\AI\AiUsage;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiConversationMessagesResult
{
    #[SerializedName("ConversationId")]
    private ?string $conversationId = null;

    #[SerializedName("Agent")]
    private ?string $agent = null;

    #[SerializedName("Parameters")]
    private ?array $parameters = null;

    #[SerializedName("TotalUsage")]
    private ?AiUsage $totalUsage = null;

    #[SerializedName("LastMessageAt")]
    private ?DateTimeInterface $lastMessageAt = null;

    #[SerializedName("CreatedAt")]
    private ?DateTimeInterface $createdAt = null;

    #[SerializedName("Messages")]
    private ?AiConversationMessageList $messages = null;

    #[SerializedName("HasMoreMessages")]
    private bool $hasMoreMessages = false;

    #[SerializedName("SubConversationIds")]
    private ?array $subConversationIds = null;

    #[SerializedName("Attachments")]
    private ?array $attachments = null;

    public function getConversationId(): ?string
    {
        return $this->conversationId;
    }

    public function setConversationId(?string $conversationId): void
    {
        $this->conversationId = $conversationId;
    }

    public function getAgent(): ?string
    {
        return $this->agent;
    }

    public function setAgent(?string $agent): void
    {
        $this->agent = $agent;
    }

    public function getParameters(): ?array
    {
        return $this->parameters;
    }

    public function setParameters(?array $parameters): void
    {
        $this->parameters = $parameters;
    }

    public function getTotalUsage(): ?AiUsage
    {
        return $this->totalUsage;
    }

    public function setTotalUsage(?AiUsage $totalUsage): void
    {
        $this->totalUsage = $totalUsage;
    }

    public function getLastMessageAt(): ?DateTimeInterface
    {
        return $this->lastMessageAt;
    }

    public function setLastMessageAt(?DateTimeInterface $lastMessageAt): void
    {
        $this->lastMessageAt = $lastMessageAt;
    }

    public function getCreatedAt(): ?DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?DateTimeInterface $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getMessages(): ?AiConversationMessageList
    {
        return $this->messages;
    }

    public function setMessages(null|AiConversationMessageList|array $messages): void
    {
        $this->messages = is_array($messages) ? AiConversationMessageList::fromArray($messages) : $messages;
    }

    public function isHasMoreMessages(): bool
    {
        return $this->hasMoreMessages;
    }

    public function setHasMoreMessages(bool $hasMoreMessages): void
    {
        $this->hasMoreMessages = $hasMoreMessages;
    }

    public function getSubConversationIds(): ?array
    {
        return $this->subConversationIds;
    }

    public function setSubConversationIds(?array $subConversationIds): void
    {
        $this->subConversationIds = $subConversationIds;
    }

    public function getAttachments(): ?array
    {
        return $this->attachments;
    }

    public function setAttachments(?array $attachments): void
    {
        $this->attachments = $attachments;
    }
}
