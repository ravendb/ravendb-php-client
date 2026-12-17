<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Documents\Operations\ConnectionStrings\ConnectionString;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\ServerWide\ConnectionStringType;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

class AiConnectionString extends ConnectionString
{
    private const SETTINGS_NAMES = [
        "OpenAiSettings", "AzureOpenAiSettings", "OllamaSettings", "EmbeddedSettings", "GoogleSettings",
        "HuggingFaceSettings", "MistralAiSettings", "VertexSettings", "AnthropicSettings"
    ];

    #[SerializedName("Identifier")]
    private ?string $identifier = null;

    #[SerializedName("ModelType")]
    private ?AiModelType $modelType = null;

    #[SerializedName("OpenAiSettings")]
    private ?OpenAiSettings $openAiSettings = null;

    #[SerializedName("AzureOpenAiSettings")]
    private ?AzureOpenAiSettings $azureOpenAiSettings = null;

    #[SerializedName("OllamaSettings")]
    private ?OllamaSettings $ollamaSettings = null;

    #[SerializedName("EmbeddedSettings")]
    private ?EmbeddedSettings $embeddedSettings = null;

    #[SerializedName("GoogleSettings")]
    private ?GoogleSettings $googleSettings = null;

    #[SerializedName("HuggingFaceSettings")]
    private ?HuggingFaceSettings $huggingFaceSettings = null;

    #[SerializedName("MistralAiSettings")]
    private ?MistralAiSettings $mistralAiSettings = null;

    #[SerializedName("VertexSettings")]
    private ?VertexSettings $vertexSettings = null;

    #[SerializedName("AnthropicSettings")]
    private ?AnthropicSettings $anthropicSettings = null;

    public function __construct()
    {
        $this->modelType = AiModelType::textEmbeddings();
    }

    #[SerializedName("Type")]
    public function getType(): ConnectionStringType
    {
        return ConnectionStringType::ai();
    }

    public function validate(array &$errors): bool
    {
        $count = count($errors);

        $configuredSettings = $this->getConfiguredSettings();
        foreach ($configuredSettings as $settings) {
            $settings->validateFields($errors);
        }

        if (count($configuredSettings) == 0) {
            $errors[] = "At least one of the following settings must be set: " . implode(", ", self::SETTINGS_NAMES);
        } elseif (count($configuredSettings) > 1) {
            $names = array_map(fn($s) => (new \ReflectionClass($s))->getShortName(), $configuredSettings);
            $errors[] = "Only one of the following settings can be set: " . implode(", ", $names);
        }

        if ($this->anthropicSettings !== null && $this->modelType?->isTextEmbeddings()) {
            $errors[] = "'Anthropic' does not support the 'TextEmbeddings' model type; it can only be used for 'Chat'.";
        }

        return $count == count($errors);
    }

    public function generateIdentifier(): ?string
    {
        return AiTaskIdentifierHelper::generateIdentifier($this->getName());
    }

    public function validateIdentifier(?array &$errors = null): bool
    {
        return AiTaskIdentifierHelper::validateIdentifier($this->identifier, $errors);
    }

    public function ensureIdentifier(?array &$errors = null): bool
    {
        if ($this->identifier === null || trim($this->identifier) === '') {
            try {
                $this->identifier = $this->generateIdentifier();
            } catch (IllegalStateException $e) {
                $errors = [$e->getMessage()];
                return false;
            }
        }

        return $this->validateIdentifier($errors);
    }

    public function compare(?AiConnectionString $newConnectionString): int
    {
        if ($newConnectionString === null) {
            return AiSettingsCompareDifferences::ALL;
        }

        $result = AiSettingsCompareDifferences::NONE;

        if ($this->identifier !== $newConnectionString->identifier) {
            $result |= AiSettingsCompareDifferences::IDENTIFIER;
        }

        if ((string)$this->modelType !== (string)$newConnectionString->modelType) {
            $result |= AiSettingsCompareDifferences::MODEL_ARCHITECTURE;
        }

        if ((string)$this->getActiveProvider() !== (string)$newConnectionString->getActiveProvider()) {
            return AiSettingsCompareDifferences::ALL;
        }

        $settings = $this->getActiveProviderInstance();
        if ($settings === null) {
            return AiSettingsCompareDifferences::ALL;
        }

        return $result | $settings->compare($newConnectionString->getActiveProviderInstance());
    }

    public function isEqual(?ConnectionString $connectionString): bool
    {
        if (!$connectionString instanceof AiConnectionString || $this->getName() !== $connectionString->getName()) {
            return false;
        }

        if ($this->identifier !== $connectionString->identifier || (string)$this->modelType !== (string)$connectionString->modelType) {
            return false;
        }

        if ((string)$this->getActiveProvider() !== (string)$connectionString->getActiveProvider()) {
            return false;
        }

        $settings = $this->getActiveProviderInstance();

        return $settings === null || $settings->compare($connectionString->getActiveProviderInstance()) == AiSettingsCompareDifferences::NONE;
    }

    public function usingEncryptedCommunicationChannel(): bool
    {
        $provider = $this->getActiveProvider();

        return match (true) {
            $provider->isOllama() => str_starts_with($this->ollamaSettings->getUri() ?? '', "https"),
            $provider->isOpenAi() => str_starts_with($this->openAiSettings->getEndpoint() ?? '', "https"),
            $provider->isAzureOpenAi() => str_starts_with($this->azureOpenAiSettings->getEndpoint() ?? '', "https"),
            $provider->isMistralAi() => str_starts_with($this->mistralAiSettings->getEndpoint() ?? '', "https"),
            $provider->isHuggingFace() => self::isDefaultOrHttps($this->huggingFaceSettings->getEndpoint()),
            $provider->isAnthropic() => self::isDefaultOrHttps($this->anthropicSettings->getEndpoint()),
            $provider->isEmbedded(), $provider->isGoogle(), $provider->isVertex() => true,
            default => throw new IllegalStateException("Unknown AI connector type: " . $provider),
        };
    }

    private static function isDefaultOrHttps(?string $endpoint): bool
    {
        return $endpoint === null || trim($endpoint) === '' || str_starts_with($endpoint, "https");
    }

    #[Ignore]
    public function getActiveProvider(): AiConnectorType
    {
        return match (true) {
            $this->openAiSettings !== null => AiConnectorType::openAi(),
            $this->azureOpenAiSettings !== null => AiConnectorType::azureOpenAi(),
            $this->ollamaSettings !== null => AiConnectorType::ollama(),
            $this->embeddedSettings !== null => AiConnectorType::embedded(),
            $this->googleSettings !== null => AiConnectorType::google(),
            $this->huggingFaceSettings !== null => AiConnectorType::huggingFace(),
            $this->mistralAiSettings !== null => AiConnectorType::mistralAi(),
            $this->vertexSettings !== null => AiConnectorType::vertex(),
            $this->anthropicSettings !== null => AiConnectorType::anthropic(),
            default => AiConnectorType::none(),
        };
    }

    #[Ignore]
    public function getActiveProviderInstance(): ?AbstractAiSettings
    {
        return $this->getConfiguredSettings()[0] ?? null;
    }

    /** @return AbstractAiSettings[] */
    private function getConfiguredSettings(): array
    {
        return array_values(array_filter([
            $this->openAiSettings,
            $this->azureOpenAiSettings,
            $this->ollamaSettings,
            $this->embeddedSettings,
            $this->googleSettings,
            $this->huggingFaceSettings,
            $this->mistralAiSettings,
            $this->vertexSettings,
            $this->anthropicSettings,
        ]));
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): void
    {
        $this->identifier = $identifier;
    }

    public function getModelType(): ?AiModelType
    {
        return $this->modelType;
    }

    public function setModelType(?AiModelType $modelType): void
    {
        $this->modelType = $modelType;
    }

    public function getOpenAiSettings(): ?OpenAiSettings
    {
        return $this->openAiSettings;
    }

    public function setOpenAiSettings(?OpenAiSettings $openAiSettings): void
    {
        $this->openAiSettings = $openAiSettings;
    }

    public function getAzureOpenAiSettings(): ?AzureOpenAiSettings
    {
        return $this->azureOpenAiSettings;
    }

    public function setAzureOpenAiSettings(?AzureOpenAiSettings $azureOpenAiSettings): void
    {
        $this->azureOpenAiSettings = $azureOpenAiSettings;
    }

    public function getOllamaSettings(): ?OllamaSettings
    {
        return $this->ollamaSettings;
    }

    public function setOllamaSettings(?OllamaSettings $ollamaSettings): void
    {
        $this->ollamaSettings = $ollamaSettings;
    }

    public function getEmbeddedSettings(): ?EmbeddedSettings
    {
        return $this->embeddedSettings;
    }

    public function setEmbeddedSettings(?EmbeddedSettings $embeddedSettings): void
    {
        $this->embeddedSettings = $embeddedSettings;
    }

    public function getGoogleSettings(): ?GoogleSettings
    {
        return $this->googleSettings;
    }

    public function setGoogleSettings(?GoogleSettings $googleSettings): void
    {
        $this->googleSettings = $googleSettings;
    }

    public function getHuggingFaceSettings(): ?HuggingFaceSettings
    {
        return $this->huggingFaceSettings;
    }

    public function setHuggingFaceSettings(?HuggingFaceSettings $huggingFaceSettings): void
    {
        $this->huggingFaceSettings = $huggingFaceSettings;
    }

    public function getMistralAiSettings(): ?MistralAiSettings
    {
        return $this->mistralAiSettings;
    }

    public function setMistralAiSettings(?MistralAiSettings $mistralAiSettings): void
    {
        $this->mistralAiSettings = $mistralAiSettings;
    }

    public function getVertexSettings(): ?VertexSettings
    {
        return $this->vertexSettings;
    }

    public function setVertexSettings(?VertexSettings $vertexSettings): void
    {
        $this->vertexSettings = $vertexSettings;
    }

    public function getAnthropicSettings(): ?AnthropicSettings
    {
        return $this->anthropicSettings;
    }

    public function setAnthropicSettings(?AnthropicSettings $anthropicSettings): void
    {
        $this->anthropicSettings = $anthropicSettings;
    }
}
