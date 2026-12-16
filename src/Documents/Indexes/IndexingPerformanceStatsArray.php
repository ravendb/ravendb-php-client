<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Type\TypedArray;

class IndexingPerformanceStatsArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(IndexingPerformanceStats::class);
    }
}
