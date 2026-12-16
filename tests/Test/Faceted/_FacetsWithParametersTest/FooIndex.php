<?php

namespace tests\RavenDB\Test\Faceted\_FacetsWithParametersTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class FooIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from foo in docs.Foos select new { foo.dateIn, foo.dateIn2, foo.age, foo.decimalValue, foo.doubleValue, foo.floatValue, foo.longValue }";
    }
}
