<?php

namespace tests\RavenDB\Test\Client\Spatial\_WktSanitizerTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class SpatialIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.SpatialDocs select new { wkt = CreateSpatialField(doc.wkt) }";
    }
}
