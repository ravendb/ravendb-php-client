<?php

namespace tests\RavenDB\Test\Issues\RavenDB_10590Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DocsIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Docs select new { id = doc.Id, strVal = doc.strVal }";

        $this->reduce = "from result in results " .
            "group result by result.id " .
            "into g " .
            "let doc = g.First() " .
            "select new { id = doc.id, strVal = doc.strVal }";
    }
}
