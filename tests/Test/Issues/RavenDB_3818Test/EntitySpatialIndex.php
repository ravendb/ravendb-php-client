<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3818Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class EntitySpatialIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from entity in docs.Entities select new { entity.id, coordinates = entity.coordinates }";

        $this->spatial("coordinates", function($x) { return $x->cartesian()->boundingBoxIndex(); });
    }
}
