<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Type\ValueObjectInterface;

class AiConnectorType implements ValueObjectInterface
{
    private const NONE = 'None';
    private const OPEN_AI = 'OpenAi';
    private const AZURE_OPEN_AI = 'AzureOpenAi';
    private const OLLAMA = 'Ollama';
    private const EMBEDDED = 'Embedded';
    private const GOOGLE = 'Google';
    private const HUGGING_FACE = 'HuggingFace';
    private const MISTRAL_AI = 'MistralAi';
    private const VERTEX = 'Vertex';
    private const ANTHROPIC = 'Anthropic';

    private string $value;

    public function __construct(string $value)
    {
        $this->setValue($value);
    }

    public function __toString(): string
    {
        return $this->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function isNone(): bool
    {
        return $this->value == self::NONE;
    }

    public static function none(): AiConnectorType
    {
        return new AiConnectorType(self::NONE);
    }

    public function isOpenAi(): bool
    {
        return $this->value == self::OPEN_AI;
    }

    public static function openAi(): AiConnectorType
    {
        return new AiConnectorType(self::OPEN_AI);
    }

    public function isAzureOpenAi(): bool
    {
        return $this->value == self::AZURE_OPEN_AI;
    }

    public static function azureOpenAi(): AiConnectorType
    {
        return new AiConnectorType(self::AZURE_OPEN_AI);
    }

    public function isOllama(): bool
    {
        return $this->value == self::OLLAMA;
    }

    public static function ollama(): AiConnectorType
    {
        return new AiConnectorType(self::OLLAMA);
    }

    public function isEmbedded(): bool
    {
        return $this->value == self::EMBEDDED;
    }

    public static function embedded(): AiConnectorType
    {
        return new AiConnectorType(self::EMBEDDED);
    }

    public function isGoogle(): bool
    {
        return $this->value == self::GOOGLE;
    }

    public static function google(): AiConnectorType
    {
        return new AiConnectorType(self::GOOGLE);
    }

    public function isHuggingFace(): bool
    {
        return $this->value == self::HUGGING_FACE;
    }

    public static function huggingFace(): AiConnectorType
    {
        return new AiConnectorType(self::HUGGING_FACE);
    }

    public function isMistralAi(): bool
    {
        return $this->value == self::MISTRAL_AI;
    }

    public static function mistralAi(): AiConnectorType
    {
        return new AiConnectorType(self::MISTRAL_AI);
    }

    public function isVertex(): bool
    {
        return $this->value == self::VERTEX;
    }

    public static function vertex(): AiConnectorType
    {
        return new AiConnectorType(self::VERTEX);
    }

    public function isAnthropic(): bool
    {
        return $this->value == self::ANTHROPIC;
    }

    public static function anthropic(): AiConnectorType
    {
        return new AiConnectorType(self::ANTHROPIC);
    }
}
