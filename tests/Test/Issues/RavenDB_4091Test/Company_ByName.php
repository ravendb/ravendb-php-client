<?php

namespace tests\RavenDB\Test\Issues\RavenDB_4091Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Company_ByName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from c in docs.Companies select new { c.name }";
    }
}
