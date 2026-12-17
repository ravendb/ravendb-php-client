<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

abstract class OpenAiBaseSettings extends AbstractAiSettings
{
    #[SerializedName("ApiKey")]
    private ?string $apiKey = null;

    #[SerializedName("Endpoint")]
    private ?string $endpoint = null;

    #[SerializedName("Model")]
    private ?string $model = null;

    #[SerializedName("Dimensions")]
    private ?int $dimensions = null;

    #[SerializedName("Temperature")]
    private ?float $temperature = null;

    #[SerializedName("EnablePromptCache")]
    private ?bool $enablePromptCache = null;

    public function __construct(?string $apiKey = null, ?string $endpoint = null, ?string $model = null, ?int $dimensions = null, ?float $temperature = null)
    {
        $this->apiKey = $apiKey;
        $this->endpoint = $endpoint;
        $this->model = $model;
        $this->dimensions = $dimensions;
        $this->temperature = $temperature;
    }

    public function validateFields(array &$errors): void
    {
        $this->coreValidateFields($errors);

        if (self::isNullOrWhiteSpace($this->apiKey)) {
            $errors[] = "Value of `ApiKey` field cannot be empty.";
        }
    }

    protected function coreValidateFields(array &$errors): void
    {
        parent::validateFields($errors);

        if (self::isNullOrWhiteSpace($this->model)) {
            $errors[] = "Value of `Model` field cannot be empty.";
        }

        if ($this->dimensions !== null && $this->dimensions <= 0) {
            $errors[] = "Value of `Dimensions` field must be positive.";
        }

        if ($this->temperature !== null && $this->temperature < 0) {
            $errors[] = "Value of `Temperature` field must be non-negative.";
        }
    }

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof OpenAiBaseSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = AiSettingsCompareDifferences::NONE;

        if (self::differs($this->apiKey, $other->apiKey)) {
            $differences |= AiSettingsCompareDifferences::AUTHENTICATION_SETTINGS;
        }

        if (self::differs($this->endpoint, $other->endpoint)) {
            $differences |= AiSettingsCompareDifferences::ENDPOINT_CONFIGURATION;
        }

        if (self::differs($this->model, $other->model)) {
            $differences |= AiSettingsCompareDifferences::MODEL_ARCHITECTURE;
        }

        if (self::differs($this->dimensions, $other->dimensions)) {
            $differences |= AiSettingsCompareDifferences::EMBEDDING_DIMENSIONS;
        }

        if (self::differs($this->temperature, $other->temperature) || self::differs($this->enablePromptCache, $other->enablePromptCache)) {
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

    public function getEndpoint(): ?string
    {
        return $this->endpoint;
    }

    public function setEndpoint(?string $endpoint): void
    {
        $this->endpoint = $endpoint;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): void
    {
        $this->model = $model;
    }

    public function getDimensions(): ?int
    {
        return $this->dimensions;
    }

    public function setDimensions(?int $dimensions): void
    {
        $this->dimensions = $dimensions;
    }

    public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    public function setTemperature(?float $temperature): void
    {
        $this->temperature = $temperature;
    }

    public function getEnablePromptCache(): ?bool
    {
        return $this->enablePromptCache;
    }

    public function setEnablePromptCache(?bool $enablePromptCache): void
    {
        $this->enablePromptCache = $enablePromptCache;
    }
}
