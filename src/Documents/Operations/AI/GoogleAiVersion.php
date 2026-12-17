<?php

namespace RavenDB\Documents\Operations\AI;

use RavenDB\Type\ValueObjectInterface;

class GoogleAiVersion implements ValueObjectInterface
{
    private const V1 = 'V1';
    private const V1_BETA = 'V1_Beta';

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

    public function isV1(): bool
    {
        return $this->value == self::V1;
    }

    public static function v1(): GoogleAiVersion
    {
        return new GoogleAiVersion(self::V1);
    }

    public function isV1Beta(): bool
    {
        return $this->value == self::V1_BETA;
    }

    public static function v1Beta(): GoogleAiVersion
    {
        return new GoogleAiVersion(self::V1_BETA);
    }
}
