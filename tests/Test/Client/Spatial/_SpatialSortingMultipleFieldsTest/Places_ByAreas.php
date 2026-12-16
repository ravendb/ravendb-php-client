<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Places_ByAreas extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from p in docs.Places select new { p.name, areas = p.areas.Select(a => CreateSpatialField(a)) }";
    }
}
