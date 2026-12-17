<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\ValueObjectInterface;

class AiMessageRole implements ValueObjectInterface
{
    private const SYSTEM = 'System';
    private const USER = 'User';
    private const ASSISTANT = 'Assistant';
    private const SUMMARY = 'Summary';
    private const INTERNAL = 'Internal';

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

    public function isSystem(): bool
    {
        return $this->value == self::SYSTEM;
    }

    public static function system(): AiMessageRole
    {
        return new AiMessageRole(self::SYSTEM);
    }

    public function isUser(): bool
    {
        return $this->value == self::USER;
    }

    public static function user(): AiMessageRole
    {
        return new AiMessageRole(self::USER);
    }

    public function isAssistant(): bool
    {
        return $this->value == self::ASSISTANT;
    }

    public static function assistant(): AiMessageRole
    {
        return new AiMessageRole(self::ASSISTANT);
    }

    public function isSummary(): bool
    {
        return $this->value == self::SUMMARY;
    }

    public static function summary(): AiMessageRole
    {
        return new AiMessageRole(self::SUMMARY);
    }

    public function isInternal(): bool
    {
        return $this->value == self::INTERNAL;
    }

    public static function internal(): AiMessageRole
    {
        return new AiMessageRole(self::INTERNAL);
    }
}
