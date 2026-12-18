<?php

namespace RavenDB\Documents\Replication;

use RavenDB\Type\TypedArray;

class ReplicationErrorArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(ReplicationError::class);
    }
}
