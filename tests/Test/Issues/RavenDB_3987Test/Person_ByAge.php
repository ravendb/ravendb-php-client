<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3987Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Person_ByAge extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from person in docs.People select new { age = person.age }";
    }
}
