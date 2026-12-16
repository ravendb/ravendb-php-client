<?php

namespace RavenDB\Documents\DataArchival;

use RavenDB\Type\ValueObjectInterface;

class ArchivedDataProcessingBehavior implements ValueObjectInterface
{
    private const EXCLUDE_ARCHIVED = 'ExcludeArchived';
    private const INCLUDE_ARCHIVED = 'IncludeArchived';
    private const ARCHIVED_ONLY = 'ArchivedOnly';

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

    public function isExcludeArchived(): bool
    {
        return $this->value == self::EXCLUDE_ARCHIVED;
    }

    public static function excludeArchived(): ArchivedDataProcessingBehavior
    {
        return new ArchivedDataProcessingBehavior(self::EXCLUDE_ARCHIVED);
    }

    public function isIncludeArchived(): bool
    {
        return $this->value == self::INCLUDE_ARCHIVED;
    }

    public static function includeArchived(): ArchivedDataProcessingBehavior
    {
        return new ArchivedDataProcessingBehavior(self::INCLUDE_ARCHIVED);
    }

    public function isArchivedOnly(): bool
    {
        return $this->value == self::ARCHIVED_ONLY;
    }

    public static function archivedOnly(): ArchivedDataProcessingBehavior
    {
        return new ArchivedDataProcessingBehavior(self::ARCHIVED_ONLY);
    }
}
