<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10504Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DocumentIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from documents in docs.Documents select new { name = documents.name }";
    }
}
