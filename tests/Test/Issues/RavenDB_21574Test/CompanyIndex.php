<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21574Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\SearchEngineType;

class CompanyIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from company in docs.Companies select new { company.name }";
        $this->searchEngineType = SearchEngineType::corax();
    }
}
