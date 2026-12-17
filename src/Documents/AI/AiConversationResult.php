<?php

namespace RavenDB\Documents\AI;

use RavenDB\Type\ValueObjectInterface;

class AiConversationResult implements ValueObjectInterface
{
    private const DONE = 'Done';
    private const ACTION_REQUIRED = 'ActionRequired';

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

    public function isDone(): bool
    {
        return $this->value == self::DONE;
    }

    public static function done(): AiConversationResult
    {
        return new AiConversationResult(self::DONE);
    }

    public function isActionRequired(): bool
    {
        return $this->value == self::ACTION_REQUIRED;
    }

    public static function actionRequired(): AiConversationResult
    {
        return new AiConversationResult(self::ACTION_REQUIRED);
    }
}
