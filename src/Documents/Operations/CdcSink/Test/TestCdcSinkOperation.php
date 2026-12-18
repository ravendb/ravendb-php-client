<?php

namespace RavenDB\Documents\Operations\CdcSink\Test;

use RavenDB\Type\ValueObjectInterface;

class TestCdcSinkOperation implements ValueObjectInterface
{
    private const UPSERT = 'Upsert';
    private const DELETE = 'Delete';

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

    public function isUpsert(): bool
    {
        return $this->value == self::UPSERT;
    }

    public static function upsert(): TestCdcSinkOperation
    {
        return new TestCdcSinkOperation(self::UPSERT);
    }

    public function isDelete(): bool
    {
        return $this->value == self::DELETE;
    }

    public static function delete(): TestCdcSinkOperation
    {
        return new TestCdcSinkOperation(self::DELETE);
    }
}
