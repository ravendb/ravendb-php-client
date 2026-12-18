<?php

namespace RavenDB\Documents\Changes;

use RavenDB\Type\ValueObjectInterface;

class TimeSeriesChangeTypes implements ValueObjectInterface
{
    public const NONE = 'None';
    public const PUT = 'Put';
    public const DELETE = 'Delete';
    public const MIXED = 'Mixed';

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

    public static function none(): TimeSeriesChangeTypes
    {
        return new TimeSeriesChangeTypes(self::NONE);
    }

    public function isPut(): bool
    {
        return $this->value == self::PUT;
    }

    public static function put(): TimeSeriesChangeTypes
    {
        return new TimeSeriesChangeTypes(self::PUT);
    }

    public function isDelete(): bool
    {
        return $this->value == self::DELETE;
    }

    public static function delete(): TimeSeriesChangeTypes
    {
        return new TimeSeriesChangeTypes(self::DELETE);
    }

    public function isMixed(): bool
    {
        return $this->value == self::MIXED;
    }

    public static function mixed(): TimeSeriesChangeTypes
    {
        return new TimeSeriesChangeTypes(self::MIXED);
    }
}
