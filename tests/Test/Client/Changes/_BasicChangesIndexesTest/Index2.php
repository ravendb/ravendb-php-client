<?php

namespace tests\RavenDB\Test\Client\Changes\_BasicChangesIndexesTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Index2 extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from c in docs.Companies select new { c.name }";
    }
}
