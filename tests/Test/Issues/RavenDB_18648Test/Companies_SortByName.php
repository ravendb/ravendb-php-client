<?php

namespace tests\RavenDB\Test\Issues\RavenDB_18648Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Companies_SortByName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from company in docs.Companies select new { company.Name }";
    }
}
