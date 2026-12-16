<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6667Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Authors_ByNameAndBooks extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from author in docs.Authors select new { name = author.name, books = author.bookIds.Select(x => LoadDocument(x, \"Books\").name) }";
    }
}
