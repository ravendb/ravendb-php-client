<?php

namespace RavenDB\ServerWide\Operations\TrafficWatch;

use RavenDB\Type\ValueObjectInterface;

class TrafficWatchMode implements ValueObjectInterface
{
    public const NONE = 'None';
    public const OFF = 'Off';
    public const TO_LOG_FILE = 'ToLogFile';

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

    public static function none(): TrafficWatchMode
    {
        return new TrafficWatchMode(self::NONE);
    }

    public function isOff(): bool
    {
        return $this->value == self::OFF;
    }

    public static function off(): TrafficWatchMode
    {
        return new TrafficWatchMode(self::OFF);
    }

    public function isToLogFile(): bool
    {
        return $this->value == self::TO_LOG_FILE;
    }

    public static function toLogFile(): TrafficWatchMode
    {
        return new TrafficWatchMode(self::TO_LOG_FILE);
    }
}
