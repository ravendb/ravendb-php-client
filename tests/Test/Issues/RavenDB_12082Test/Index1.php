<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12082Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Index1 extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from c in docs.Companies select new { c.name }";
        $this->getConfiguration()["Indexing.MapTimeoutInSec"] = "55";
    }
}
