<?php

namespace RavenDB\ServerWide\Operations\Integrations\PostgreSQL;

use RavenDB\Type\TypedArray;

class PostgreSqlUserArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(PostgreSqlUser::class);
    }
}
