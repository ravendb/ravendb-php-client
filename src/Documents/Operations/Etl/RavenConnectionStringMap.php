<?php

namespace RavenDB\Documents\Operations\Etl;

use RavenDB\Type\TypedMap;

class RavenConnectionStringMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(RavenConnectionString::class);
    }
}
