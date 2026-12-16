<?php

namespace RavenDB\Documents\Indexes;

final class IndexDefinitionCompareDifferences
{
    public const NONE = 0;
    public const MAPS = 1 << 1;
    public const REDUCE = 1 << 3;
    public const FIELDS = 1 << 5;
    public const CONFIGURATION = 1 << 6;
    public const LOCK_MODE = 1 << 7;
    public const PRIORITY = 1 << 8;
    public const STATE = 1 << 9;
    public const ADDITIONAL_SOURCES = 1 << 10;
    public const ADDITIONAL_ASSEMBLIES = 1 << 11;
    public const DEPLOYMENT_MODE = 1 << 12;
    public const COMPOUND_FIELDS = 1 << 13;
    public const ARCHIVED_DATA_PROCESSING_BEHAVIOR = 1 << 14;
    public const SCHEMA_VALIDATION_CONFIGURATION = 1 << 15;

    public const ALL = self::MAPS | self::REDUCE | self::FIELDS | self::CONFIGURATION | self::LOCK_MODE
        | self::PRIORITY | self::STATE | self::ADDITIONAL_SOURCES | self::ADDITIONAL_ASSEMBLIES
        | self::DEPLOYMENT_MODE | self::COMPOUND_FIELDS | self::ARCHIVED_DATA_PROCESSING_BEHAVIOR
        | self::SCHEMA_VALIDATION_CONFIGURATION;

    public const REINDEX_REQUIRED_MASK = self::MAPS | self::REDUCE | self::FIELDS | self::CONFIGURATION
        | self::ADDITIONAL_SOURCES | self::ADDITIONAL_ASSEMBLIES;
}
