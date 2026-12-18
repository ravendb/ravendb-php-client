<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Type\ValueObjectInterface;

class MigrationStatus implements ValueObjectInterface
{
    private const PENDING = 'Pending';
    private const MOVING = 'Moving';
    private const MOVED = 'Moved';
    private const OWNERSHIP_TRANSFERRED = 'OwnershipTransferred';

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

    public function isPending(): bool
    {
        return $this->value == self::PENDING;
    }

    public static function pending(): MigrationStatus
    {
        return new MigrationStatus(self::PENDING);
    }

    public function isMoving(): bool
    {
        return $this->value == self::MOVING;
    }

    public static function moving(): MigrationStatus
    {
        return new MigrationStatus(self::MOVING);
    }

    public function isMoved(): bool
    {
        return $this->value == self::MOVED;
    }

    public static function moved(): MigrationStatus
    {
        return new MigrationStatus(self::MOVED);
    }

    public function isOwnershipTransferred(): bool
    {
        return $this->value == self::OWNERSHIP_TRANSFERRED;
    }

    public static function ownershipTransferred(): MigrationStatus
    {
        return new MigrationStatus(self::OWNERSHIP_TRANSFERRED);
    }
}
