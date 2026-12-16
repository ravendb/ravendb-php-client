<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Type\ValueObjectInterface;

class OSType implements ValueObjectInterface
{
    public const WINDOWS = 'Windows';
    public const LINUX = 'Linux';
    public const MAC_OS = 'MacOS';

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

    public function isWindows(): bool
    {
        return $this->value == self::WINDOWS;
    }

    public static function windows(): self
    {
        return new self(self::WINDOWS);
    }

    public function isLinux(): bool
    {
        return $this->value == self::LINUX;
    }

    public static function linux(): self
    {
        return new self(self::LINUX);
    }

    public function isMacOS(): bool
    {
        return $this->value == self::MAC_OS;
    }

    public static function macOS(): self
    {
        return new self(self::MAC_OS);
    }
}
