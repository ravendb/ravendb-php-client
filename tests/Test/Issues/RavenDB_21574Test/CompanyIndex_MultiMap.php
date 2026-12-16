<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21574Test;

use RavenDB\Documents\Indexes\AbstractMultiMapIndexCreationTask;
use RavenDB\Documents\Indexes\SearchEngineType;

class CompanyIndex_MultiMap extends AbstractMultiMapIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->addMap("from company in docs.Companies select new { company.name }");
        $this->reduce = "from result in results group result by result.name into g select new { name = g.Key }";
        $this->searchEngineType = SearchEngineType::corax();
    }
}
