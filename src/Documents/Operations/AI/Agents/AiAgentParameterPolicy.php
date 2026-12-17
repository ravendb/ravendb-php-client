<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\ValueObjectInterface;

class AiAgentParameterPolicy implements ValueObjectInterface
{
    private const DEFAULT = 'Default';
    private const FORBID_MODEL_GENERATION = 'ForbidModelGeneration';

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

    public function isDefault(): bool
    {
        return $this->value == self::DEFAULT;
    }

    public static function default(): AiAgentParameterPolicy
    {
        return new AiAgentParameterPolicy(self::DEFAULT);
    }

    public function isForbidModelGeneration(): bool
    {
        return $this->value == self::FORBID_MODEL_GENERATION;
    }

    public static function forbidModelGeneration(): AiAgentParameterPolicy
    {
        return new AiAgentParameterPolicy(self::FORBID_MODEL_GENERATION);
    }
}
