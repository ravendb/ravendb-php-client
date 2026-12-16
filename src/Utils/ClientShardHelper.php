<?php

namespace RavenDB\Utils;

use RavenDB\Exceptions\IllegalArgumentException;

class ClientShardHelper
{
    public static function toShardName(string $database, int $shardNumber): string
    {
        if (str_contains($database, '$')) {
            throw new IllegalArgumentException('Expected a non shard name but got ' . $database);
        }

        if ($shardNumber < 0) {
            throw new IllegalArgumentException('Shard number must be non-negative');
        }

        return $database . '$' . $shardNumber;
    }

    public static function toDatabaseName(string $shardName): string
    {
        $shardNumberPosition = strpos($shardName, '$');
        if ($shardNumberPosition === false) {
            return $shardName;
        }

        return substr($shardName, 0, $shardNumberPosition);
    }
}
