<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingDynamicQueryWithRemoteServerTest;

use RavenDB\Type\TypedList;

class TagList extends TypedList
{
    public function __construct()
    {
        parent::__construct(Tag::class);
    }
}
