<?php

namespace RavenDB\Documents\Session;

class OptimisticConcurrencyMode
{
    private const NONE = 'None';
    private const WRITES = 'Writes';
    private const WRITES_AND_READS = 'WritesAndReads';

    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function isNone(): bool
    {
        return self::NONE === $this->value;
    }

    public function isWrites(): bool
    {
        return self::WRITES === $this->value;
    }

    public function isWritesAndReads(): bool
    {
        return self::WRITES_AND_READS === $this->value;
    }

    public static function none(): OptimisticConcurrencyMode
    {
        return new OptimisticConcurrencyMode(self::NONE);
    }

    public static function writes(): OptimisticConcurrencyMode
    {
        return new OptimisticConcurrencyMode(self::WRITES);
    }

    public static function writesAndReads(): OptimisticConcurrencyMode
    {
        return new OptimisticConcurrencyMode(self::WRITES_AND_READS);
    }
}
