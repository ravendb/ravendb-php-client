<?php

namespace RavenDB\Documents\Operations\Replication;

use RavenDB\Type\TypedArray;

class DetailedReplicationHubAccessArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(DetailedReplicationHubAccess::class);
    }
}
