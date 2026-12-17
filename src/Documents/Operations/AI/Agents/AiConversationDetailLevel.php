<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\ValueObjectInterface;

class AiConversationDetailLevel implements ValueObjectInterface
{
    private const SIMPLE = 'Simple';
    private const DETAILED = 'Detailed';
    private const FULL = 'Full';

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

    public function isSimple(): bool
    {
        return $this->value == self::SIMPLE;
    }

    public static function simple(): AiConversationDetailLevel
    {
        return new AiConversationDetailLevel(self::SIMPLE);
    }

    public function isDetailed(): bool
    {
        return $this->value == self::DETAILED;
    }

    public static function detailed(): AiConversationDetailLevel
    {
        return new AiConversationDetailLevel(self::DETAILED);
    }

    public function isFull(): bool
    {
        return $this->value == self::FULL;
    }

    public static function full(): AiConversationDetailLevel
    {
        return new AiConversationDetailLevel(self::FULL);
    }
}
