<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Type\TypedMap;

class ShardBucketMigrationMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(ShardBucketMigration::class);
    }
}
