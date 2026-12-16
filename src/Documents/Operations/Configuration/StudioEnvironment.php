<?php

namespace RavenDB\Documents\Operations\Configuration;

use RavenDB\Type\ValueObjectInterface;

class StudioEnvironment implements ValueObjectInterface
{
    public const NONE = 'None';
    public const DEVELOPMENT = 'Development';
    public const TESTING = 'Testing';
    public const PRODUCTION = 'Production';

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

    public static function none(): StudioEnvironment
    {
        return new StudioEnvironment(self::NONE);
    }

    public function isDevelopment(): bool
    {
        return $this->value == self::DEVELOPMENT;
    }

    public static function development(): StudioEnvironment
    {
        return new StudioEnvironment(self::DEVELOPMENT);
    }

    public function isTesting(): bool
    {
        return $this->value == self::TESTING;
    }

    public static function testing(): StudioEnvironment
    {
        return new StudioEnvironment(self::TESTING);
    }

    public function isProduction(): bool
    {
        return $this->value == self::PRODUCTION;
    }

    public static function production(): StudioEnvironment
    {
        return new StudioEnvironment(self::PRODUCTION);
    }
}
