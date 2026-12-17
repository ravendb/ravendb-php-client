<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\ValueObjectInterface;

class AiAgentActionRequestType implements ValueObjectInterface
{
    private const USER_ACTION = 'UserAction';
    private const SUB_AGENT = 'SubAgent';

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

    public function isUserAction(): bool
    {
        return $this->value == self::USER_ACTION;
    }

    public static function userAction(): AiAgentActionRequestType
    {
        return new AiAgentActionRequestType(self::USER_ACTION);
    }

    public function isSubAgent(): bool
    {
        return $this->value == self::SUB_AGENT;
    }

    public static function subAgent(): AiAgentActionRequestType
    {
        return new AiAgentActionRequestType(self::SUB_AGENT);
    }
}
