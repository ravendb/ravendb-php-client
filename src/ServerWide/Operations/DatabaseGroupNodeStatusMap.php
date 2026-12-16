<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Type\TypedMap;

class DatabaseGroupNodeStatusMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(DatabaseGroupNodeStatus::class);
    }
}
