<?php

namespace RavenDB\Documents\Operations\Etl\Snowflake;

use RavenDB\Type\TypedList;

class SnowflakeEtlTableList extends TypedList
{
    public function __construct()
    {
        parent::__construct(SnowflakeEtlTable::class);
    }
}
