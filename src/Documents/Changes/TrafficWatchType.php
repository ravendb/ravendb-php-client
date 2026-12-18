<?php

namespace RavenDB\Documents\Changes;

use RavenDB\Type\ValueObjectInterface;

class TrafficWatchType implements ValueObjectInterface
{
    public const HTTP = 'Http';
    public const TCP = 'Tcp';
    public const POSTGRES = 'Postgres';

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

    public function isHttp(): bool
    {
        return $this->value == self::HTTP;
    }

    public static function http(): TrafficWatchType
    {
        return new TrafficWatchType(self::HTTP);
    }

    public function isTcp(): bool
    {
        return $this->value == self::TCP;
    }

    public static function tcp(): TrafficWatchType
    {
        return new TrafficWatchType(self::TCP);
    }

    public function isPostgres(): bool
    {
        return $this->value == self::POSTGRES;
    }

    public static function postgres(): TrafficWatchType
    {
        return new TrafficWatchType(self::POSTGRES);
    }
}
