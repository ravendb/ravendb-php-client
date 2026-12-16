<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class UploadType implements ValueObjectInterface
{
    private const REGULAR = 'Regular';
    private const CHUNKED = 'Chunked';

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

    public function isRegular(): bool
    {
        return $this->value == self::REGULAR;
    }

    public static function regular(): UploadType
    {
        return new UploadType(self::REGULAR);
    }

    public function isChunked(): bool
    {
        return $this->value == self::CHUNKED;
    }

    public static function chunked(): UploadType
    {
        return new UploadType(self::CHUNKED);
    }
}
