<?php

namespace RavenDB\Documents\Session;

use RavenDB\Type\ValueObjectInterface;

class NullsOrdering implements ValueObjectInterface
{
    public const DEFAULT = 'Default';
    public const FIRST = 'First';
    public const LAST = 'Last';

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

    public static function default(): NullsOrdering
    {
        return new NullsOrdering(self::DEFAULT);
    }

    public function isFirst(): bool
    {
        return $this->value == self::FIRST;
    }

    public static function first(): NullsOrdering
    {
        return new NullsOrdering(self::FIRST);
    }

    public function isLast(): bool
    {
        return $this->value == self::LAST;
    }

    public static function last(): NullsOrdering
    {
        return new NullsOrdering(self::LAST);
    }
}
