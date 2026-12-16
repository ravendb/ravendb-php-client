<?php

namespace tests\RavenDB\Test\Client\Spatial\_SpatialSortingMultipleFieldsTest;

use RavenDB\Documents\Indexes\AbstractJavaScriptIndexCreationTask;

class Shops_ByBranches_JavaScript extends AbstractJavaScriptIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->setMaps(["map('Shops', s => ({ name: s.name, branches: s.branches.length ? s.branches.map(b => createSpatialField(b.lat, b.lng)) : [] }))"]);
    }
}
