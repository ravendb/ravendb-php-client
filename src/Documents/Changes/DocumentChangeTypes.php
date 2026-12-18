<?php

namespace RavenDB\Documents\Changes;

use RavenDB\Type\ValueObjectInterface;

class DocumentChangeTypes implements ValueObjectInterface
{
    public const NONE = 'None';
    public const PUT = 'Put';
    public const DELETE = 'Delete';
    public const BULK_INSERT_STARTED = 'BulkInsertStarted';
    public const BULK_INSERT_ENDED = 'BulkInsertEnded';
    public const BULK_INSERT_ERROR = 'BulkInsertError';
    public const DELETE_ON_TOMBSTONE_REPLICATION = 'DeleteOnTombstoneReplication';
    public const CONFLICT = 'Conflict';
    public const COMMON = 'Common';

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

    public static function none(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::NONE);
    }

    public function isPut(): bool
    {
        return $this->value == self::PUT;
    }

    public static function put(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::PUT);
    }

    public function isDelete(): bool
    {
        return $this->value == self::DELETE;
    }

    public static function delete(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::DELETE);
    }

    public function isBulkInsertStarted(): bool
    {
        return $this->value == self::BULK_INSERT_STARTED;
    }

    public static function bulkInsertStarted(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::BULK_INSERT_STARTED);
    }

    public function isBulkInsertEnded(): bool
    {
        return $this->value == self::BULK_INSERT_ENDED;
    }

    public static function bulkInsertEnded(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::BULK_INSERT_ENDED);
    }

    public function isBulkInsertError(): bool
    {
        return $this->value == self::BULK_INSERT_ERROR;
    }

    public static function bulkInsertError(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::BULK_INSERT_ERROR);
    }

    public function isDeleteOnTombstoneReplication(): bool
    {
        return $this->value == self::DELETE_ON_TOMBSTONE_REPLICATION;
    }

    public static function deleteOnTombstoneReplication(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::DELETE_ON_TOMBSTONE_REPLICATION);
    }

    public function isConflict(): bool
    {
        return $this->value == self::CONFLICT;
    }

    public static function conflict(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::CONFLICT);
    }

    public function isCommon(): bool
    {
        return $this->value == self::COMMON;
    }

    public static function common(): DocumentChangeTypes
    {
        return new DocumentChangeTypes(self::COMMON);
    }
}
