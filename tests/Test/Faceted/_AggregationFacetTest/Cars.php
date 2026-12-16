<?php

namespace tests\RavenDB\Test\Faceted\_AggregationFacetTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldStorage;

class Cars extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from car in docs.Cars select new { car.make, car.year, car.price }";
        $this->store("price", FieldStorage::yes());
    }
}
