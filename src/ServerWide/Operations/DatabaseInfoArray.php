<?php

namespace RavenDB\ServerWide\Operations;

use RavenDB\Type\TypedArray;

class DatabaseInfoArray extends TypedArray
{
    public function __construct()
    {
        parent::__construct(DatabaseInfo::class);
    }
}
