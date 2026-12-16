<?php

namespace tests\RavenDB\Test\Issues\RavenDB_7315Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Index extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from e in docs.MyEntities select new { e.authorId, e.title, e.language }";
    }
}
