<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use RavenDB\Type\ValueObjectInterface;

class TestCdcSinkRowSelector implements ValueObjectInterface
{
    private const FIRST = 'First';
    private const BY_PRIMARY_KEY = 'ByPrimaryKey';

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

    public function isFirst(): bool
    {
        return $this->value == self::FIRST;
    }

    public static function first(): TestCdcSinkRowSelector
    {
        return new TestCdcSinkRowSelector(self::FIRST);
    }

    public function isByPrimaryKey(): bool
    {
        return $this->value == self::BY_PRIMARY_KEY;
    }

    public static function byPrimaryKey(): TestCdcSinkRowSelector
    {
        return new TestCdcSinkRowSelector(self::BY_PRIMARY_KEY);
    }
}
