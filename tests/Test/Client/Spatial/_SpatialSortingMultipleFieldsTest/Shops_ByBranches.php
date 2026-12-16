<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Shops_ByBranches extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from s in docs.Shops select new { s.name, s.chain, branches = s.branches.Select(b => CreateSpatialField(b.lat, b.lng)) }";
    }
}
