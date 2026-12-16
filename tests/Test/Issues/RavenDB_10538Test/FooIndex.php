<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10538Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class FooIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from foo in docs.Foos select new { foo.dateIn, foo.age }";
    }
}
