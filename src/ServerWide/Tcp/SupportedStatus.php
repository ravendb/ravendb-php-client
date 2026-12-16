<?php

namespace RavenDB\ServerWide\Tcp;

use RavenDB\Type\ValueObjectInterface;

class SupportedStatus implements ValueObjectInterface
{
    private const OUT_OF_RANGE = 'OutOfRange';
    private const NOT_SUPPORTED = 'NotSupported';
    private const SUPPORTED = 'Supported';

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

    public function isOutOfRange(): bool
    {
        return $this->value == self::OUT_OF_RANGE;
    }

    public static function outOfRange(): SupportedStatus
    {
        return new SupportedStatus(self::OUT_OF_RANGE);
    }

    public function isNotSupported(): bool
    {
        return $this->value == self::NOT_SUPPORTED;
    }

    public static function notSupported(): SupportedStatus
    {
        return new SupportedStatus(self::NOT_SUPPORTED);
    }

    public function isSupported(): bool
    {
        return $this->value == self::SUPPORTED;
    }

    public static function supported(): SupportedStatus
    {
        return new SupportedStatus(self::SUPPORTED);
    }
}
