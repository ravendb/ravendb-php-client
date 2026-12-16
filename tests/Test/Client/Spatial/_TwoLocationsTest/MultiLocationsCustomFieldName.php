<?php

namespace tests\RavenDB\Test\Client\Spatial\_TwoLocationsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class MultiLocationsCustomFieldName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from e in docs.Events select new { e.name, someField = e.locations.Select(x => CreateSpatialField(x.lat, x.lng)) }";
    }
}
