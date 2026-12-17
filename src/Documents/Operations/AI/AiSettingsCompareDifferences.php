<?php

namespace RavenDB\Documents\Operations\AI;

class AiSettingsCompareDifferences
{
    public const NONE = 0;
    public const IDENTIFIER = 1 << 0;
    public const EMBEDDING_DIMENSIONS = 1 << 1;
    public const MODEL_ARCHITECTURE = 1 << 2;
    public const ENDPOINT_CONFIGURATION = 1 << 3;
    public const AUTHENTICATION_SETTINGS = 1 << 4;
    public const DEPLOYMENT_CONFIGURATION = 1 << 5;

    public const EMBEDDING_STRUCTURE = self::IDENTIFIER | self::EMBEDDING_DIMENSIONS | self::MODEL_ARCHITECTURE;
    public const CONNECTION_CONFIG = self::ENDPOINT_CONFIGURATION | self::AUTHENTICATION_SETTINGS;
    public const REQUIRES_EMBEDDINGS_REGENERATION = self::EMBEDDING_STRUCTURE | self::DEPLOYMENT_CONFIGURATION;
    public const ALL = self::REQUIRES_EMBEDDINGS_REGENERATION | self::CONNECTION_CONFIG;
}
