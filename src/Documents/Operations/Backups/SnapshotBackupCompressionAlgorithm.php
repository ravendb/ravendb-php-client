<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class SnapshotBackupCompressionAlgorithm implements ValueObjectInterface
{
    private const DEFLATE = 'Deflate';
    private const ZSTD = 'Zstd';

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

    public function isDeflate(): bool
    {
        return $this->value == self::DEFLATE;
    }

    public static function deflate(): SnapshotBackupCompressionAlgorithm
    {
        return new SnapshotBackupCompressionAlgorithm(self::DEFLATE);
    }

    public function isZstd(): bool
    {
        return $this->value == self::ZSTD;
    }

    public static function zstd(): SnapshotBackupCompressionAlgorithm
    {
        return new SnapshotBackupCompressionAlgorithm(self::ZSTD);
    }
}
