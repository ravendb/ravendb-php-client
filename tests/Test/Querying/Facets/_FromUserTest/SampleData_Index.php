<?php

namespace tests\RavenDB\Test\Querying\Facets\_FromUserTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldStorage;

class SampleData_Index extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.SampleDatas select new { doc.name, tag = doc.tag, totalCount = 1 }";
        $this->store("name", FieldStorage::yes());
    }
}
