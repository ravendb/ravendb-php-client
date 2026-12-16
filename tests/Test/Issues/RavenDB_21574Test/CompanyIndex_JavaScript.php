<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21574Test;

use RavenDB\Documents\Indexes\AbstractJavaScriptIndexCreationTask;
use RavenDB\Documents\Indexes\SearchEngineType;

class CompanyIndex_JavaScript extends AbstractJavaScriptIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->setMaps(["map('Companies', function(company) { return { name: company.name } });"]);
        $this->searchEngineType = SearchEngineType::corax();
    }

    public function getIndexName(): string
    {
        return "Companies/JavaScript";
    }
}
