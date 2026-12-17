<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Type\ValueObjectInterface;

class AiModelType implements ValueObjectInterface
{
    private const TEXT_EMBEDDINGS = 'TextEmbeddings';
    private const CHAT = 'Chat';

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

    public function isTextEmbeddings(): bool
    {
        return $this->value == self::TEXT_EMBEDDINGS;
    }

    public static function textEmbeddings(): AiModelType
    {
        return new AiModelType(self::TEXT_EMBEDDINGS);
    }

    public function isChat(): bool
    {
        return $this->value == self::CHAT;
    }

    public static function chat(): AiModelType
    {
        return new AiModelType(self::CHAT);
    }
}
