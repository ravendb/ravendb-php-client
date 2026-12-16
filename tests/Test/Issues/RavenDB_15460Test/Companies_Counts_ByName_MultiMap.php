<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15460Test;

use RavenDB\Documents\Indexes\AbstractMultiMapIndexCreationTask;
use RavenDB\Documents\Indexes\IndexPriority;

class Companies_Counts_ByName_MultiMap extends AbstractMultiMapIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->addMap("from company in docs.Companies select new { company.name, count = 1 }");
        $this->reduce = "from result in results group result by result.name into g select new { name = g.Key, count = g.Sum(x => x.count) }";
        $this->setPriority(IndexPriority::high());
    }
}
