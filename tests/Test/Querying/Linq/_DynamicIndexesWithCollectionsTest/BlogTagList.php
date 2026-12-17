<?php

namespace tests\RavenDB\Test\Querying\Linq\_DynamicIndexesWithCollectionsTest;

use RavenDB\Type\TypedList;

class BlogTagList extends TypedList
{
    public function __construct()
    {
        parent::__construct(BlogTag::class);
    }
}
