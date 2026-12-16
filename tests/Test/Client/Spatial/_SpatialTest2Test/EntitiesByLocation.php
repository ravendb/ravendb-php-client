<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialTest2Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class EntitiesByLocation extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from entity in docs.Entities select new { coordinates = CreateSpatialField(entity.latitude, entity.longitude) }";
    }
}
