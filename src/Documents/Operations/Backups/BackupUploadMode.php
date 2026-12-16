<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class BackupUploadMode implements ValueObjectInterface
{
    private const DEFAULT = 'Default';
    private const DIRECT_UPLOAD = 'DirectUpload';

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

    public function isDefault(): bool
    {
        return $this->value == self::DEFAULT;
    }

    public static function default(): BackupUploadMode
    {
        return new BackupUploadMode(self::DEFAULT);
    }

    public function isDirectUpload(): bool
    {
        return $this->value == self::DIRECT_UPLOAD;
    }

    public static function directUpload(): BackupUploadMode
    {
        return new BackupUploadMode(self::DIRECT_UPLOAD);
    }
}
