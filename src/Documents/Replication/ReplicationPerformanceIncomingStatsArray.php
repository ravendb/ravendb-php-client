<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Type\TypedArray;

class ReplicationPerformanceIncomingStatsArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(ReplicationPerformanceIncomingStats::class);
    }
}
