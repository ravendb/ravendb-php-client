<?php

namespace RavenDB\Documents\Changes;

use RavenDB\Type\ValueObjectInterface;

class CounterChangeTypes implements ValueObjectInterface
{
    public const NONE = 'None';
    public const PUT = 'Put';
    public const DELETE = 'Delete';
    public const INCREMENT = 'Increment';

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

    public function isNone(): bool
    {
        return $this->value == self::NONE;
    }

    public static function none(): CounterChangeTypes
    {
        return new CounterChangeTypes(self::NONE);
    }

    public function isPut(): bool
    {
        return $this->value == self::PUT;
    }

    public static function put(): CounterChangeTypes
    {
        return new CounterChangeTypes(self::PUT);
    }

    public function isDelete(): bool
    {
        return $this->value == self::DELETE;
    }

    public static function delete(): CounterChangeTypes
    {
        return new CounterChangeTypes(self::DELETE);
    }

    public function isIncrement(): bool
    {
        return $this->value == self::INCREMENT;
    }

    public static function increment(): CounterChangeTypes
    {
        return new CounterChangeTypes(self::INCREMENT);
    }
}
