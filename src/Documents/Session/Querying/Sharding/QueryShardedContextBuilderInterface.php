<?php

namespace RavenDB\Documents\Session\Querying\Sharding;

interface QueryShardedContextBuilderInterface
{
    public function byDocumentId(string $id): QueryShardedContextBuilderInterface;

    public function byDocumentIds(array $ids): QueryShardedContextBuilderInterface;

    public function byPrefix(string $prefix): QueryShardedContextBuilderInterface;

    public function byPrefixes(array $prefixes): QueryShardedContextBuilderInterface;
}
