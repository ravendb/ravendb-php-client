<?php

namespace RavenDB\Documents\Operations\AI\Agents;

use RavenDB\Type\ValueObjectInterface;

class AiAgentParameterValueType implements ValueObjectInterface
{
    private const DEFAULT = 'Default';
    private const STRING = 'String';
    private const NUMBER = 'Number';
    private const BOOLEAN = 'Boolean';
    private const ARRAY_OF_STRING = 'ArrayOfString';
    private const ARRAY_OF_NUMBER = 'ArrayOfNumber';
    private const ARRAY_OF_BOOLEAN = 'ArrayOfBoolean';
    private const NULL = 'Null';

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

    public static function default(): AiAgentParameterValueType
    {
        return new AiAgentParameterValueType(self::DEFAULT);
    }

    public function isString(): bool
    {
        return $this->value == self::STRING;
    }

    public static function string(): AiAgentParameterValueType
    {
        return new AiAgentParameterValueType(self::STRING);
    }

    public function isNumber(): bool
    {
        return $this->value == self::NUMBER;
    }

    public static function number(): AiAgentParameterValueType
    {
        return new AiAgentParameterValueType(self::NUMBER);
    }

    public function isBoolean(): bool
    {
        return $this->value == self::BOOLEAN;
    }

    public static function boolean(): AiAgentParameterValueType
    {
        return new AiAgentParameterValueType(self::BOOLEAN);
    }

    public function isArrayOfString(): bool
    {
        return $this->value == self::ARRAY_OF_STRING;
    }

    public static function arrayOfString(): AiAgentParameterValueType
    {
        return new AiAgentParameterValueType(self::ARRAY_OF_STRING);
    }

    public function isArrayOfNumber(): bool
    {
        return $this->value == self::ARRAY_OF_NUMBER;
    }

    public static function arrayOfNumber(): AiAgentParameterValueType
    {
        return new AiAgentParameterValueType(self::ARRAY_OF_NUMBER);
    }

    public function isArrayOfBoolean(): bool
    {
        return $this->value == self::ARRAY_OF_BOOLEAN;
    }

    public static function arrayOfBoolean(): AiAgentParameterValueType
    {
        return new AiAgentParameterValueType(self::ARRAY_OF_BOOLEAN);
    }

    public function isNull(): bool
    {
        return $this->value == self::NULL;
    }

    public static function null(): AiAgentParameterValueType
    {
        return new AiAgentParameterValueType(self::NULL);
    }
}
