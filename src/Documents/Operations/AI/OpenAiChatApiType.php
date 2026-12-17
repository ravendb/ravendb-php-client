<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Type\ValueObjectInterface;

class OpenAiChatApiType implements ValueObjectInterface
{
    private const RESPONSES = 'Responses';
    private const CHAT_COMPLETIONS = 'ChatCompletions';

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

    public function isResponses(): bool
    {
        return $this->value == self::RESPONSES;
    }

    public static function responses(): OpenAiChatApiType
    {
        return new OpenAiChatApiType(self::RESPONSES);
    }

    public function isChatCompletions(): bool
    {
        return $this->value == self::CHAT_COMPLETIONS;
    }

    public static function chatCompletions(): OpenAiChatApiType
    {
        return new OpenAiChatApiType(self::CHAT_COMPLETIONS);
    }
}
