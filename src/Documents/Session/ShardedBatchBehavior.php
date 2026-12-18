<?php

namespace RavenDB\Documents\Session;

use RavenDB\Type\ValueObjectInterface;

class ShardedBatchBehavior implements ValueObjectInterface
{
    private const DEFAULT = 'Default';
    private const TRANSACTIONAL_SINGLE_BUCKET_ONLY = 'TransactionalSingleBucketOnly';
    private const NON_TRANSACTIONAL_MULTI_BUCKET = 'NonTransactionalMultiBucket';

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

    public static function default(): ShardedBatchBehavior
    {
        return new ShardedBatchBehavior(self::DEFAULT);
    }

    /**
     * Batch commands touch a single bucket only, with single node transaction guarantees.
     * The server rejects a batch that spans multiple buckets.
     */
    public function isTransactionalSingleBucketOnly(): bool
    {
        return $this->value == self::TRANSACTIONAL_SINGLE_BUCKET_ONLY;
    }

    public static function transactionalSingleBucketOnly(): ShardedBatchBehavior
    {
        return new ShardedBatchBehavior(self::TRANSACTIONAL_SINGLE_BUCKET_ONLY);
    }

    /**
     * Batch commands may spread over multiple buckets and shards, without ACID guarantees.
     */
    public function isNonTransactionalMultiBucket(): bool
    {
        return $this->value == self::NON_TRANSACTIONAL_MULTI_BUCKET;
    }

    public static function nonTransactionalMultiBucket(): ShardedBatchBehavior
    {
        return new ShardedBatchBehavior(self::NON_TRANSACTIONAL_MULTI_BUCKET);
    }
}
