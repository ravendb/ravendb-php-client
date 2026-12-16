<?php

namespace tests\RavenDB\Test\MailingList\_NberardiTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class SpatialIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from e in docs.SpatialEntities select new { coordinates = CreateSpatialField(e.latitude, e.longitude) }";
    }
}
