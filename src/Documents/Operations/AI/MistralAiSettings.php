<?php

namespace RavenDB\Documents\Operations\AI;

use Symfony\Component\Serializer\Attribute\SerializedName;

class MistralAiSettings extends AbstractAiSettings
{
    #[SerializedName("Model")]
    private ?string $model = null;

    #[SerializedName("Endpoint")]
    private ?string $endpoint = null;

    #[SerializedName("ApiKey")]
    private ?string $apiKey = null;

    public function __construct(?string $model = null, ?string $apiKey = null, ?string $endpoint = null)
    {
        $this->model = $model;
        $this->apiKey = $apiKey;
        $this->endpoint = $endpoint;
    }

    public function validateFields(array &$errors): void
    {
        parent::validateFields($errors);

        if (self::isNullOrWhiteSpace($this->model)) {
            $errors[] = "Value of `Model` field cannot be empty.";
        }

        if (self::isNullOrWhiteSpace($this->endpoint)) {
            $errors[] = "Value of `Endpoint` field cannot be empty.";
        }

        if (self::isNullOrWhiteSpace($this->apiKey)) {
            $errors[] = "Value of `ApiKey` field cannot be empty.";
        }
    }

    public function compare(?AbstractAiSettings $other): int
    {
        if (!$other instanceof MistralAiSettings) {
            return AiSettingsCompareDifferences::ALL;
        }

        $differences = AiSettingsCompareDifferences::NONE;

        if (self::differs($this->model, $other->model)) {
            $differences |= AiSettingsCompareDifferences::MODEL_ARCHITECTURE;
        }

        if (self::differs($this->endpoint, $other->endpoint)) {
            $differences |= AiSettingsCompareDifferences::ENDPOINT_CONFIGURATION;
        }

        if (self::differs($this->apiKey, $other->apiKey)) {
            $differences |= AiSettingsCompareDifferences::AUTHENTICATION_SETTINGS;
        }

        return $differences;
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

    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    public function setApiKey(?string $apiKey): void
    {
        $this->apiKey = $apiKey;
    }
}
