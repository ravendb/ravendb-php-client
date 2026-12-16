<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class CompressionLevel implements ValueObjectInterface
{
    private const OPTIMAL = 'Optimal';
    private const FASTEST = 'Fastest';
    private const NO_COMPRESSION = 'NoCompression';
    private const SMALLEST_SIZE = 'SmallestSize';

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

    public function isOptimal(): bool
    {
        return $this->value == self::OPTIMAL;
    }

    public static function optimal(): CompressionLevel
    {
        return new CompressionLevel(self::OPTIMAL);
    }

    public function isFastest(): bool
    {
        return $this->value == self::FASTEST;
    }

    public static function fastest(): CompressionLevel
    {
        return new CompressionLevel(self::FASTEST);
    }

    public function isNoCompression(): bool
    {
        return $this->value == self::NO_COMPRESSION;
    }

    public static function noCompression(): CompressionLevel
    {
        return new CompressionLevel(self::NO_COMPRESSION);
    }

    public function isSmallestSize(): bool
    {
        return $this->value == self::SMALLEST_SIZE;
    }

    public static function smallestSize(): CompressionLevel
    {
        return new CompressionLevel(self::SMALLEST_SIZE);
    }
}
