<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use DateTimeInterface;
use RavenDB\Documents\Operations\AI\AiUsage;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiConversationMessage
{
    #[SerializedName("Role")]
    private ?AiMessageRole $role = null;

    #[SerializedName("Content")]
    private ?string $content = null;

    #[SerializedName("Attachments")]
    private ?array $attachments = null;

    #[SerializedName("Timestamp")]
    private ?DateTimeInterface $timestamp = null;

    #[SerializedName("ToolCalls")]
    private ?AiToolCallResultList $toolCalls = null;

    #[SerializedName("Usage")]
    private ?AiUsage $usage = null;

    #[SerializedName("SubConversationId")]
    private ?string $subConversationId = null;

    public function getRole(): ?AiMessageRole
    {
        return $this->role;
    }

    public function setRole(?AiMessageRole $role): void
    {
        $this->role = $role;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): void
    {
        $this->content = $content;
    }

    public function getAttachments(): ?array
    {
        return $this->attachments;
    }

    public function setAttachments(?array $attachments): void
    {
        $this->attachments = $attachments;
    }

    public function getTimestamp(): ?DateTimeInterface
    {
        return $this->timestamp;
    }

    public function setTimestamp(?DateTimeInterface $timestamp): void
    {
        $this->timestamp = $timestamp;
    }

    public function getToolCalls(): ?AiToolCallResultList
    {
        return $this->toolCalls;
    }

    public function setToolCalls(null|AiToolCallResultList|array $toolCalls): void
    {
        $this->toolCalls = is_array($toolCalls) ? AiToolCallResultList::fromArray($toolCalls) : $toolCalls;
    }

    public function getUsage(): ?AiUsage
    {
        return $this->usage;
    }

    public function setUsage(?AiUsage $usage): void
    {
        $this->usage = $usage;
    }

    public function getSubConversationId(): ?string
    {
        return $this->subConversationId;
    }

    public function setSubConversationId(?string $subConversationId): void
    {
        $this->subConversationId = $subConversationId;
    }
}
