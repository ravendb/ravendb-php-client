<?php

namespace RavenDB\Documents\Operations\Backups;

use RavenDB\Type\ValueObjectInterface;

class BackupTaskType implements ValueObjectInterface
{
    private const PERIODIC = 'Periodic';
    private const ONE_TIME = 'OneTime';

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

    public function isPeriodic(): bool
    {
        return $this->value == self::PERIODIC;
    }

    public static function periodic(): BackupTaskType
    {
        return new BackupTaskType(self::PERIODIC);
    }

    public function isOneTime(): bool
    {
        return $this->value == self::ONE_TIME;
    }

    public static function oneTime(): BackupTaskType
    {
        return new BackupTaskType(self::ONE_TIME);
    }
}
