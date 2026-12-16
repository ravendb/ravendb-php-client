<?php

namespace RavenDB\Documents\Operations\Etl\Queue;

use RavenDB\Type\TypedMap;

class QueueConnectionStringMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(QueueConnectionString::class);
    }
}
