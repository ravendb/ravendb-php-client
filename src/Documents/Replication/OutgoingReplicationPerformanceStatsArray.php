<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Type\TypedArray;

class OutgoingReplicationPerformanceStatsArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(OutgoingReplicationPerformanceStats::class);
    }
}
