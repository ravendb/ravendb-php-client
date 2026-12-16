<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Type\TypedArray;

class IndexPerformanceStatsArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(IndexPerformanceStats::class);
    }
}
