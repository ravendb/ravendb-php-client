<?php

namespace RavenDB\Documents\Operations\Etl\Snowflake;

use RavenDB\Type\TypedMap;

class SnowflakeConnectionStringMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(SnowflakeConnectionString::class);
    }
}
