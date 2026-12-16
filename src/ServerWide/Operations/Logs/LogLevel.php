<?php

namespace RavenDB\ServerWide\Operations\Logs;

use RavenDB\Type\ValueObjectInterface;

class LogLevel implements ValueObjectInterface
{
    public const TRACE = 'Trace';
    public const DEBUG = 'Debug';
    public const INFO = 'Info';
    public const WARN = 'Warn';
    public const ERROR = 'Error';
    public const FATAL = 'Fatal';
    public const OFF = 'Off';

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

    public function isTrace(): bool
    {
        return $this->value == self::TRACE;
    }

    public static function trace(): LogLevel
    {
        return new LogLevel(self::TRACE);
    }

    public function isDebug(): bool
    {
        return $this->value == self::DEBUG;
    }

    public static function debug(): LogLevel
    {
        return new LogLevel(self::DEBUG);
    }

    public function isInfo(): bool
    {
        return $this->value == self::INFO;
    }

    public static function info(): LogLevel
    {
        return new LogLevel(self::INFO);
    }

    public function isWarn(): bool
    {
        return $this->value == self::WARN;
    }

    public static function warn(): LogLevel
    {
        return new LogLevel(self::WARN);
    }

    public function isError(): bool
    {
        return $this->value == self::ERROR;
    }

    public static function error(): LogLevel
    {
        return new LogLevel(self::ERROR);
    }

    public function isFatal(): bool
    {
        return $this->value == self::FATAL;
    }

    public static function fatal(): LogLevel
    {
        return new LogLevel(self::FATAL);
    }

    public function isOff(): bool
    {
        return $this->value == self::OFF;
    }

    public static function off(): LogLevel
    {
        return new LogLevel(self::OFF);
    }
}
