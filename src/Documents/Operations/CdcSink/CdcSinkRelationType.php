<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Type\ValueObjectInterface;

class CdcSinkRelationType implements ValueObjectInterface
{
    private const ARRAY = 'Array';
    private const MAP = 'Map';
    private const VALUE = 'Value';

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

    public function isArray(): bool
    {
        return $this->value == self::ARRAY;
    }

    public static function array(): CdcSinkRelationType
    {
        return new CdcSinkRelationType(self::ARRAY);
    }

    public function isMap(): bool
    {
        return $this->value == self::MAP;
    }

    public static function map(): CdcSinkRelationType
    {
        return new CdcSinkRelationType(self::MAP);
    }

    public function isValue(): bool
    {
        return $this->value == self::VALUE;
    }

    public static function value(): CdcSinkRelationType
    {
        return new CdcSinkRelationType(self::VALUE);
    }
}
