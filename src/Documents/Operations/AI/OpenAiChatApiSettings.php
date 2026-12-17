<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class OpenAiChatApiSettings extends OpenAiBaseSettings
{
    #[SerializedName("ChatApi")]
    private ?OpenAiChatApiType $chatApi = null;

    #[SerializedName("ReasoningEffort")]
    private ?string $reasoningEffort = null;

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof OpenAiChatApiSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = parent::compare($other);

        if (self::differs($this->chatApi, $other->chatApi) || self::differs($this->reasoningEffort, $other->reasoningEffort)) {
            $differences |= AiSettingsCompareDifferences::ENDPOINT_CONFIGURATION;
        }

        return $differences;
    }

    public function getChatApi(): ?OpenAiChatApiType
    {
        return $this->chatApi;
    }

    public function setChatApi(?OpenAiChatApiType $chatApi): void
    {
        $this->chatApi = $chatApi;
    }

    public function getReasoningEffort(): ?string
    {
        return $this->reasoningEffort;
    }

    public function setReasoningEffort(?string $reasoningEffort): void
    {
        $this->reasoningEffort = $reasoningEffort;
    }
}
