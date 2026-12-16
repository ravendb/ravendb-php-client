<?php

namespace tests\RavenDB\Test\Issues\RavenDB_2877Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class PersonsIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from result in docs.People select new { name = result.name }";
    }
}
