<?php

namespace RavenDB\ServerWide\Operations\Logs;

use RavenDB\Type\TypedList;

class LogFilterList extends TypedList
{
    public function __construct()
    {
        parent::__construct(LogFilter::class);
    }
}
