<?php

namespace RavenDB\Documents\Changes;

use RavenDB\Type\ValueObjectInterface;

class IndexChangeTypes implements ValueObjectInterface
{
    public const NONE = 'None';
    public const BATCH_COMPLETED = 'BatchCompleted';
    public const INDEX_ADDED = 'IndexAdded';
    public const INDEX_REMOVED = 'IndexRemoved';
    public const INDEX_DEMOTED_TO_IDLE = 'IndexDemotedToIdle';
    public const INDEX_PROMOTED_FROM_IDLE = 'IndexPromotedFromIdle';
    public const INDEX_DEMOTED_TO_DISABLED = 'IndexDemotedToDisabled';
    public const INDEX_MARKED_AS_ERRORED = 'IndexMarkedAsErrored';
    public const SIDE_BY_SIDE_REPLACE = 'SideBySideReplace';
    public const RENAMED = 'Renamed';
    public const INDEX_PAUSED = 'IndexPaused';
    public const LOCK_MODE_CHANGED = 'LockModeChanged';
    public const PRIORITY_CHANGED = 'PriorityChanged';
    public const ROLLING_INDEX_CHANGED = 'RollingIndexChanged';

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

    public static function none(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::NONE);
    }

    public function isBatchCompleted(): bool
    {
        return $this->value == self::BATCH_COMPLETED;
    }

    public static function batchCompleted(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::BATCH_COMPLETED);
    }

    public function isIndexAdded(): bool
    {
        return $this->value == self::INDEX_ADDED;
    }

    public static function indexAdded(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::INDEX_ADDED);
    }

    public function isIndexRemoved(): bool
    {
        return $this->value == self::INDEX_REMOVED;
    }

    public static function indexRemoved(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::INDEX_REMOVED);
    }

    public function isIndexDemotedToIdle(): bool
    {
        return $this->value == self::INDEX_DEMOTED_TO_IDLE;
    }

    public static function indexDemotedToIdle(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::INDEX_DEMOTED_TO_IDLE);
    }

    public function isIndexPromotedFromIdle(): bool
    {
        return $this->value == self::INDEX_PROMOTED_FROM_IDLE;
    }

    public static function indexPromotedFromIdle(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::INDEX_PROMOTED_FROM_IDLE);
    }

    public function isIndexDemotedToDisabled(): bool
    {
        return $this->value == self::INDEX_DEMOTED_TO_DISABLED;
    }

    public static function indexDemotedToDisabled(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::INDEX_DEMOTED_TO_DISABLED);
    }

    public function isIndexMarkedAsErrored(): bool
    {
        return $this->value == self::INDEX_MARKED_AS_ERRORED;
    }

    public static function indexMarkedAsErrored(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::INDEX_MARKED_AS_ERRORED);
    }

    public function isSideBySideReplace(): bool
    {
        return $this->value == self::SIDE_BY_SIDE_REPLACE;
    }

    public static function sideBySideReplace(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::SIDE_BY_SIDE_REPLACE);
    }

    public function isRenamed(): bool
    {
        return $this->value == self::RENAMED;
    }

    public static function renamed(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::RENAMED);
    }

    public function isIndexPaused(): bool
    {
        return $this->value == self::INDEX_PAUSED;
    }

    public static function indexPaused(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::INDEX_PAUSED);
    }

    public function isLockModeChanged(): bool
    {
        return $this->value == self::LOCK_MODE_CHANGED;
    }

    public static function lockModeChanged(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::LOCK_MODE_CHANGED);
    }

    public function isPriorityChanged(): bool
    {
        return $this->value == self::PRIORITY_CHANGED;
    }

    public static function priorityChanged(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::PRIORITY_CHANGED);
    }

    public function isRollingIndexChanged(): bool
    {
        return $this->value == self::ROLLING_INDEX_CHANGED;
    }

    public static function rollingIndexChanged(): IndexChangeTypes
    {
        return new IndexChangeTypes(self::ROLLING_INDEX_CHANGED);
    }
}
