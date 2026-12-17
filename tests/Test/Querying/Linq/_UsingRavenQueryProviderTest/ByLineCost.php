<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldStorage;

class ByLineCost extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();
        $this->map = 'from order in docs.Orders from line in order.lines select new { cost = line.cost }';
        $this->store('cost', FieldStorage::yes());
    }
}
