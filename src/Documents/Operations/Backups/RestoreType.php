<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class RestoreType implements ValueObjectInterface
{
    private const LOCAL = 'Local';
    private const S3 = 'S3';
    private const AZURE = 'Azure';
    private const GOOGLE_CLOUD = 'GoogleCloud';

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

    public function isLocal(): bool
    {
        return $this->value == self::LOCAL;
    }

    public static function local(): RestoreType
    {
        return new RestoreType(self::LOCAL);
    }

    public function isS3(): bool
    {
        return $this->value == self::S3;
    }

    public static function s3(): RestoreType
    {
        return new RestoreType(self::S3);
    }

    public function isAzure(): bool
    {
        return $this->value == self::AZURE;
    }

    public static function azure(): RestoreType
    {
        return new RestoreType(self::AZURE);
    }

    public function isGoogleCloud(): bool
    {
        return $this->value == self::GOOGLE_CLOUD;
    }

    public static function googleCloud(): RestoreType
    {
        return new RestoreType(self::GOOGLE_CLOUD);
    }
}
