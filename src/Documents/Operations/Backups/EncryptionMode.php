<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class EncryptionMode implements ValueObjectInterface
{
    private const NONE = 'None';
    private const USE_DATABASE_KEY = 'UseDatabaseKey';
    private const USE_PROVIDED_KEY = 'UseProvidedKey';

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

    public static function none(): EncryptionMode
    {
        return new EncryptionMode(self::NONE);
    }

    public function isUseDatabaseKey(): bool
    {
        return $this->value == self::USE_DATABASE_KEY;
    }

    public static function useDatabaseKey(): EncryptionMode
    {
        return new EncryptionMode(self::USE_DATABASE_KEY);
    }

    public function isUseProvidedKey(): bool
    {
        return $this->value == self::USE_PROVIDED_KEY;
    }

    public static function useProvidedKey(): EncryptionMode
    {
        return new EncryptionMode(self::USE_PROVIDED_KEY);
    }
}
