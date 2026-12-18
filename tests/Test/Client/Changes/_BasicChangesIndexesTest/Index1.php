<?php

namespace tests\RavenDB\Test\Client\Changes\_BasicChangesIndexesTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Index1 extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from p in docs.Products select new { p.name }";
    }
}
