<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Type\ValueObjectInterface;

class IndexResetMode implements ValueObjectInterface
{
    private const IN_PLACE = 'InPlace';
    private const SIDE_BY_SIDE = 'SideBySide';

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

    public function isInPlace(): bool
    {
        return $this->value == self::IN_PLACE;
    }

    public static function inPlace(): IndexResetMode
    {
        return new IndexResetMode(self::IN_PLACE);
    }

    public function isSideBySide(): bool
    {
        return $this->value == self::SIDE_BY_SIDE;
    }

    public static function sideBySide(): IndexResetMode
    {
        return new IndexResetMode(self::SIDE_BY_SIDE);
    }
}
