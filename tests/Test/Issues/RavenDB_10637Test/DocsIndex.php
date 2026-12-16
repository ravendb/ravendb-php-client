<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10637Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DocsIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Docs select new { doc.Id, doc.intVal }";
    }
}
