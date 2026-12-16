<?php

namespace tests\RavenDB\Test\Client\Spatial\_TwoLocationsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class MultiLocations extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from e in docs.Events select new { e.name, location = e.locations.Select(x => CreateSpatialField(x.lat, x.lng)) }";
    }
}
