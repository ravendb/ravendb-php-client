<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\Spatial\SpatialBounds;

class Places_ByCartesianAreas extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from p in docs.Places select new { p.name, areas = p.areas.Select(a => CreateSpatialField(a)) }";

        $this->spatial("areas", fn($x) => $x->cartesian()->quadPrefixTreeIndex(12, new SpatialBounds(0, 0, 2000, 2000)));
    }
}
