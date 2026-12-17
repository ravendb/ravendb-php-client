<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class AnthropicSettings extends AbstractAiSettings
{
    #[SerializedName("ApiKey")]
    private ?string $apiKey = null;

    #[SerializedName("Model")]
    private ?string $model = null;

    #[SerializedName("Endpoint")]
    private ?string $endpoint = null;

    #[SerializedName("MaxOutputTokens")]
    private ?int $maxOutputTokens = null;

    #[SerializedName("ReasoningEffort")]
    private ?string $reasoningEffort = null;

    #[SerializedName("EnablePromptCache")]
    private ?bool $enablePromptCache = null;

    #[SerializedName("ApiVersion")]
    private ?string $apiVersion = null;

    public function __construct(?string $apiKey = null, ?string $model = null, ?string $endpoint = null, ?int $maxOutputTokens = null, ?string $reasoningEffort = null)
    {
        $this->apiKey = $apiKey;
        $this->model = $model;
        $this->endpoint = $endpoint;
        $this->maxOutputTokens = $maxOutputTokens;
        $this->reasoningEffort = $reasoningEffort;
    }

    public function validateFields(array &$errors): void
    {
        parent::validateFields($errors);

        if (self::isNullOrWhiteSpace($this->apiKey)) {
            $errors[] = "Value of `ApiKey` field cannot be empty.";
        }

        if (self::isNullOrWhiteSpace($this->model)) {
            $errors[] = "Value of `Model` field cannot be empty.";
        }

        if ($this->maxOutputTokens !== null && $this->maxOutputTokens <= 0) {
            $errors[] = "Value of `MaxOutputTokens` field must be positive.";
        }
    }

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof AnthropicSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = AiSettingsCompareDifferences::NONE;

        if (self::differs($this->apiKey, $other->apiKey)) {
            $differences |= AiSettingsCompareDifferences::AUTHENTICATION_SETTINGS;
        }

        if (self::differs($this->model, $other->model)) {
            $differences |= AiSettingsCompareDifferences::MODEL_ARCHITECTURE;
        }

        if (self::differs($this->endpoint, $other->endpoint)
            || self::differs($this->maxOutputTokens, $other->maxOutputTokens)
            || self::differs($this->reasoningEffort, $other->reasoningEffort)
            || self::differs($this->enablePromptCache, $other->enablePromptCache)
            || self::differs($this->apiVersion, $other->apiVersion)) {
            $differences |= AiSettingsCompareDifferences::ENDPOINT_CONFIGURATION;
        }

        return $differences;
    }

    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    public function setApiKey(?string $apiKey): void
    {
        $this->apiKey = $apiKey;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): void
    {
        $this->model = $model;
    }

    public function getEndpoint(): ?string
    {
        return $this->endpoint;
    }

    public function setEndpoint(?string $endpoint): void
    {
        $this->endpoint = $endpoint;
    }

    public function getMaxOutputTokens(): ?int
    {
        return $this->maxOutputTokens;
    }

    public function setMaxOutputTokens(?int $maxOutputTokens): void
    {
        $this->maxOutputTokens = $maxOutputTokens;
    }

    public function getReasoningEffort(): ?string
    {
        return $this->reasoningEffort;
    }

    public function setReasoningEffort(?string $reasoningEffort): void
    {
        $this->reasoningEffort = $reasoningEffort;
    }

    public function getEnablePromptCache(): ?bool
    {
        return $this->enablePromptCache;
    }

    public function setEnablePromptCache(?bool $enablePromptCache): void
    {
        $this->enablePromptCache = $enablePromptCache;
    }

    public function getApiVersion(): ?string
    {
        return $this->apiVersion;
    }

    public function setApiVersion(?string $apiVersion): void
    {
        $this->apiVersion = $apiVersion;
    }
}
