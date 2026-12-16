<?php

namespace tests\RavenDB\Test\Client\_IncludesTest;

use RavenDB\Type\TypedList;

class LineItemList extends TypedList
{
    public function __construct()
    {
        parent::__construct(LineItem::class);
    }
}
