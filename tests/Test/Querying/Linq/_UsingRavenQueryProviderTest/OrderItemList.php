<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

use RavenDB\Type\TypedList;

class OrderItemList extends TypedList
{
    public function __construct()
    {
        parent::__construct(OrderItem::class);
    }
}
