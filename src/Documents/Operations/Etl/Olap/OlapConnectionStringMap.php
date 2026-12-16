<?php

namespace RavenDB\Documents\Operations\Etl\Olap;

use RavenDB\Type\TypedMap;

class OlapConnectionStringMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(OlapConnectionString::class);
    }
}
