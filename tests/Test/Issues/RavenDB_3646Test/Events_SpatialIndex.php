<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3646Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\Spatial\SpatialOptions;

class Events_SpatialIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from e in docs.Events select new { name = e.name, coordinates = CreateSpatialField(e.latitude, e.longitude) }";

        $this->spatialOptionsStrings['coordinates'] = new SpatialOptions();
    }
}
