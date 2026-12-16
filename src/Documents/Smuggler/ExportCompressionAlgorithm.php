<?php

namespace RavenDB\Documents\Smuggler;

use RavenDB\Type\ValueObjectInterface;

class ExportCompressionAlgorithm implements ValueObjectInterface
{
    private const ZSTD = 'Zstd';
    private const GZIP = 'Gzip';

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

    public function isZstd(): bool
    {
        return $this->value == self::ZSTD;
    }

    public static function zstd(): ExportCompressionAlgorithm
    {
        return new ExportCompressionAlgorithm(self::ZSTD);
    }

    public function isGzip(): bool
    {
        return $this->value == self::GZIP;
    }

    public static function gzip(): ExportCompressionAlgorithm
    {
        return new ExportCompressionAlgorithm(self::GZIP);
    }
}
