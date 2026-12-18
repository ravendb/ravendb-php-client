<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\Type\TypedList;

class ShardBucketRangeList extends TypedList
{
    public function __construct()
    {
        parent::__construct(ShardBucketRange::class);
    }
}
