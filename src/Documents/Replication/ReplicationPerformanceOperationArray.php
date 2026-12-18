<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Type\TypedArray;

class ReplicationPerformanceOperationArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(ReplicationPerformanceOperation::class);
    }
}
