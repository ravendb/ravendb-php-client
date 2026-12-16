<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Exceptions\IllegalStateException;

class PullReplicationPathFilterUtils
{
    public static function normalizeAndValidate(?array $allowedPaths, ?string $name): ?array
    {
        $normalizedPaths = self::normalize($allowedPaths);
        self::validate($normalizedPaths, $name);

        return $normalizedPaths;
    }

    public static function normalize(?array $allowedPaths): ?array
    {
        if ($allowedPaths === null) {
            return null;
        }

        $normalized = array_map(fn(?string $path) => trim($path ?? ''), $allowedPaths);

        return array_values(array_filter($normalized, fn(string $path) => $path !== ''));
    }

    private static function validate(?array $allowedPaths, ?string $name): void
    {
        foreach ($allowedPaths ?? [] as $path) {
            if (!str_ends_with($path, '*') || strlen($path) == 1) {
                continue;
            }

            $previous = $path[strlen($path) - 2];
            if ($previous != '/' && $previous != '-') {
                throw new IllegalStateException(
                    "When using '*' at the end of the allowed path, the previous character must be '/' or '-', but got: " . $path . " for " . $name
                );
            }
        }
    }
}
