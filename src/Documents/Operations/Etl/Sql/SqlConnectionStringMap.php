<?php

namespace RavenDB\Documents\Operations\Etl\Sql;

use RavenDB\Type\TypedMap;

class SqlConnectionStringMap extends TypedMap
{
    public function __construct()
    {
        parent::__construct(SqlConnectionString::class);
    }
}
