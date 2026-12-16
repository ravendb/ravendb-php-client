<?php

namespace RavenDB\Documents\Subscriptions;

use RavenDB\Constants\DocumentsMetadata;
use RavenDB\Exceptions\IllegalStateException;

class BatchFromServer
{
    /** @var array<array> Data messages */
    public array $messages = [];
    /** @var array<array> */
    public array $includes = [];
    /** @var array<array{includes: array, includedCounterNames: array}> */
    public array $counterIncludes = [];
    /** @var array<array> */
    public array $timeSeriesIncludes = [];

    /**
     * @return array{0: array, 1: string, 2: string} metadata, id, change vector
     */
    public static function getMetadataFromDocument(array $document): array
    {
        $metadata = $document[DocumentsMetadata::KEY] ?? null;
        if (!is_array($metadata)) {
            self::throwRequired("@metadata field");
        }

        $id = $metadata[DocumentsMetadata::ID] ?? null;
        if ($id === null) {
            self::throwRequired("@id field");
        }

        $changeVector = $metadata[DocumentsMetadata::CHANGE_VECTOR] ?? null;
        if ($changeVector === null) {
            self::throwRequired("@change-vector field");
        }

        return [$metadata, $id, $changeVector];
    }

    private static function throwRequired(string $name): never
    {
        throw new IllegalStateException("Document must have a " . $name . ".");
    }
}
