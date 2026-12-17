<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12859Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldStorage;

class Companies_ByName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from company in docs.Companies select new { name = company.name + \"_Stored\" }";

        $this->store("name", FieldStorage::yes());
    }
}
