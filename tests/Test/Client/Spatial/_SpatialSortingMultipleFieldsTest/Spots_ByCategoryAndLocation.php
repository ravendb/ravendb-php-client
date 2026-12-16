<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Spots_ByCategoryAndLocation extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from s in docs.Spots select new { s.name, s.category, location = CreateSpatialField(s.lat, s.lng) }";
    }
}
