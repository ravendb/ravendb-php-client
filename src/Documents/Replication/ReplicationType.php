<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Type\ValueObjectInterface;

class ReplicationType implements ValueObjectInterface
{
    private const EXTERNAL = 'External';
    private const PULL_AS_SINK = 'PullAsSink';
    private const PULL_AS_HUB = 'PullAsHub';
    private const INTERNAL = 'Internal';
    private const MIGRATION = 'Migration';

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

    public function isExternal(): bool
    {
        return $this->value == self::EXTERNAL;
    }

    public static function external(): ReplicationType
    {
        return new ReplicationType(self::EXTERNAL);
    }

    public function isPullAsSink(): bool
    {
        return $this->value == self::PULL_AS_SINK;
    }

    public static function pullAsSink(): ReplicationType
    {
        return new ReplicationType(self::PULL_AS_SINK);
    }

    public function isPullAsHub(): bool
    {
        return $this->value == self::PULL_AS_HUB;
    }

    public static function pullAsHub(): ReplicationType
    {
        return new ReplicationType(self::PULL_AS_HUB);
    }

    public function isInternal(): bool
    {
        return $this->value == self::INTERNAL;
    }

    public static function internal(): ReplicationType
    {
        return new ReplicationType(self::INTERNAL);
    }

    public function isMigration(): bool
    {
        return $this->value == self::MIGRATION;
    }

    public static function migration(): ReplicationType
    {
        return new ReplicationType(self::MIGRATION);
    }
}
