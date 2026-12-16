<?php

namespace tests\RavenDB\Test\Faceted\_LazyFacetsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Foos extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from foo in docs.Foos select new { foo.facet1 }";
    }
}
