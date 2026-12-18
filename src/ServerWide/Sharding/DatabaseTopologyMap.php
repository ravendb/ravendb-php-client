<?php

namespace RavenDB\ServerWide\Sharding;

use RavenDB\ServerWide\DatabaseTopology;
use RavenDB\Type\TypedMap;

class DatabaseTopologyMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(DatabaseTopology::class);
    }
}
