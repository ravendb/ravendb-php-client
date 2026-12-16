<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class People_ByHomeAndWork extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from p in docs.People select new { p.name, home = CreateSpatialField(p.homeLat, p.homeLng), work = CreateSpatialField(p.workLat, p.workLng) }";
    }
}
