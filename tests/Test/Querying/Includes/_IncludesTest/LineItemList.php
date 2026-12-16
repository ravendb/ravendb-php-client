<?php

namespace tests\RavenDB\Test\Querying\Includes\_IncludesTest;

use RavenDB\Type\TypedList;

class LineItemList extends TypedList
{
    public function __construct()
    {
        parent::__construct(LineItem::class);
    }
}
