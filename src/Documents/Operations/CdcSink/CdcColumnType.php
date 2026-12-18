<?php

namespace RavenDB\Documents\Operations\CdcSink;

use RavenDB\Type\ValueObjectInterface;

class CdcColumnType implements ValueObjectInterface
{
    private const DEFAULT = 'Default';
    private const JSON = 'Json';
    private const ATTACHMENT = 'Attachment';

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

    public static function default(): CdcColumnType
    {
        return new CdcColumnType(self::DEFAULT);
    }

    public function isJson(): bool
    {
        return $this->value == self::JSON;
    }

    public static function json(): CdcColumnType
    {
        return new CdcColumnType(self::JSON);
    }

    public function isAttachment(): bool
    {
        return $this->value == self::ATTACHMENT;
    }

    public static function attachment(): CdcColumnType
    {
        return new CdcColumnType(self::ATTACHMENT);
    }
}
