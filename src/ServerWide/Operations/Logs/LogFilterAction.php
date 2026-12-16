<?php

namespace RavenDB\ServerWide\Operations\Logs;

use RavenDB\Type\ValueObjectInterface;

class LogFilterAction implements ValueObjectInterface
{
    public const NEUTRAL = 'Neutral';
    public const LOG = 'Log';
    public const IGNORE = 'Ignore';
    public const LOG_FINAL = 'LogFinal';
    public const IGNORE_FINAL = 'IgnoreFinal';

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

    public function isNeutral(): bool
    {
        return $this->value == self::NEUTRAL;
    }

    public static function neutral(): LogFilterAction
    {
        return new LogFilterAction(self::NEUTRAL);
    }

    public function isLog(): bool
    {
        return $this->value == self::LOG;
    }

    public static function log(): LogFilterAction
    {
        return new LogFilterAction(self::LOG);
    }

    public function isIgnore(): bool
    {
        return $this->value == self::IGNORE;
    }

    public static function ignore(): LogFilterAction
    {
        return new LogFilterAction(self::IGNORE);
    }

    public function isLogFinal(): bool
    {
        return $this->value == self::LOG_FINAL;
    }

    public static function logFinal(): LogFilterAction
    {
        return new LogFilterAction(self::LOG_FINAL);
    }

    public function isIgnoreFinal(): bool
    {
        return $this->value == self::IGNORE_FINAL;
    }

    public static function ignoreFinal(): LogFilterAction
    {
        return new LogFilterAction(self::IGNORE_FINAL);
    }
}
