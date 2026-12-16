<?php

namespace RavenDB\ServerWide\Operations\OngoingTasks;

use RavenDB\Http\ResultInterface;
use RavenDB\Type\TypedArray;

class ServerWideExternalReplicationArray extends TypedArray implements ResultInterface
{
    public function __construct()
    {
        parent::__construct(ServerWideExternalReplication::class);
    }
}
