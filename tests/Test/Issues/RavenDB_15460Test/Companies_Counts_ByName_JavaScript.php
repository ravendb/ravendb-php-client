<?php

namespace tests\RavenDB\Test\Issues\RavenDB_15460Test;

use RavenDB\Documents\Indexes\AbstractJavaScriptIndexCreationTask;
use RavenDB\Documents\Indexes\IndexPriority;

class Companies_Counts_ByName_JavaScript extends AbstractJavaScriptIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->setMaps(["map('Companies', function(company) { return { name: company.name, count: 1 } });"]);
        $this->setPriority(IndexPriority::high());
    }
}
