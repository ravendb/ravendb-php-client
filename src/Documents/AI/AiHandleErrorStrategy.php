<?php

namespace RavenDB\Documents\AI;

use RavenDB\Type\ValueObjectInterface;

class AiHandleErrorStrategy implements ValueObjectInterface
{
    private const SEND_ERRORS_TO_MODEL = 'SendErrorsToModel';
    private const RAISE_IMMEDIATELY = 'RaiseImmediately';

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

    public function isSendErrorsToModel(): bool
    {
        return $this->value == self::SEND_ERRORS_TO_MODEL;
    }

    public static function sendErrorsToModel(): AiHandleErrorStrategy
    {
        return new AiHandleErrorStrategy(self::SEND_ERRORS_TO_MODEL);
    }

    public function isRaiseImmediately(): bool
    {
        return $this->value == self::RAISE_IMMEDIATELY;
    }

    public static function raiseImmediately(): AiHandleErrorStrategy
    {
        return new AiHandleErrorStrategy(self::RAISE_IMMEDIATELY);
    }
}
