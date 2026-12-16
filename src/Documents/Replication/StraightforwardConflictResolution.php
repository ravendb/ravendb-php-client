<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Type\ValueObjectInterface;

class StraightforwardConflictResolution implements ValueObjectInterface
{
    private const NONE = 'None';
    private const RESOLVE_TO_LATEST = 'ResolveToLatest';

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

    public static function none(): StraightforwardConflictResolution
    {
        return new StraightforwardConflictResolution(self::NONE);
    }

    public function isResolveToLatest(): bool
    {
        return $this->value == self::RESOLVE_TO_LATEST;
    }

    public static function resolveToLatest(): StraightforwardConflictResolution
    {
        return new StraightforwardConflictResolution(self::RESOLVE_TO_LATEST);
    }
}
