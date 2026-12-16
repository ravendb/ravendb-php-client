<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Type\TypedArray;

class ReplicationPerformanceOutgoingStatsArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(ReplicationPerformanceOutgoingStats::class);
    }
}
