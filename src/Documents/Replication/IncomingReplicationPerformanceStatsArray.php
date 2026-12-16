<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Type\TypedArray;

class IncomingReplicationPerformanceStatsArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(IncomingReplicationPerformanceStats::class);
    }
}
