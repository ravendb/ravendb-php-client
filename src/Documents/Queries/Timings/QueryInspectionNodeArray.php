<?php

namespace RavenDB\Documents\Queries\Timings;

use RavenDB\Type\TypedArray;

class QueryInspectionNodeArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(QueryInspectionNode::class);
    }
}
