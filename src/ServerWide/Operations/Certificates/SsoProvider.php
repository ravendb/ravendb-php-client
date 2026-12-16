<?php

namespace RavenDB\ServerWide\Operations\Certificates;

use RavenDB\Type\ValueObjectInterface;

class SsoProvider implements ValueObjectInterface
{
    public const GITHUB = 'Github';
    public const GOOGLE = 'Google';
    public const MICROSOFT = 'Microsoft';
    public const WINDOWS = 'Windows';

    private string $value;

    public function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public static function github(): SsoProvider
    {
        return new SsoProvider(self::GITHUB);
    }

    public static function google(): SsoProvider
    {
        return new SsoProvider(self::GOOGLE);
    }

    public static function microsoft(): SsoProvider
    {
        return new SsoProvider(self::MICROSOFT);
    }

    public static function windows(): SsoProvider
    {
        return new SsoProvider(self::WINDOWS);
    }
}
