<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Type\TypedMap;

class CompactionProgressMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(CompactionProgress::class);
    }
}
