<?php

namespace RavenDB\Documents\Indexes;

use RavenDB\Type\TypedArray;

class IndexingPerformanceOperationArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(IndexingPerformanceOperation::class);
    }
}
