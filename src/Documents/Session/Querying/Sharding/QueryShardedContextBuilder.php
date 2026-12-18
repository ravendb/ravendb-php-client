<?php

namespace RavenDB\Documents\Session\Querying\Sharding;

class QueryShardedContextBuilder implements QueryShardedContextBuilderInterface
{
    public const PARAMETER_NAME = "__shardContext";

    private array $documentIds = [];
    private array $prefixes = [];

    public function byDocumentId(string $id): QueryShardedContextBuilderInterface
    {
        $this->documentIds[strtolower($id)] ??= $id;
        return $this;
    }

    public function byDocumentIds(array $ids): QueryShardedContextBuilderInterface
    {
        foreach ($ids as $id) {
            $this->byDocumentId($id);
        }
        return $this;
    }

    public function byPrefix(string $prefix): QueryShardedContextBuilderInterface
    {
        $this->prefixes[strtolower($prefix)] ??= $prefix;
        return $this;
    }

    public function byPrefixes(array $prefixes): QueryShardedContextBuilderInterface
    {
        foreach ($prefixes as $prefix) {
            $this->byPrefix($prefix);
        }
        return $this;
    }

    public function toParameter(): array
    {
        return [
            "DocumentIds" => array_values($this->documentIds),
            "Prefixes" => array_values($this->prefixes),
        ];
    }
}
