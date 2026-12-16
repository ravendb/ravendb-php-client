<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Type\TypedMap;

class CompactionResultMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(CompactionResult::class);
    }
}
