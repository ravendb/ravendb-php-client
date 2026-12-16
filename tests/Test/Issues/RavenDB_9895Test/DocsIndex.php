<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9895Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldStorage;

class DocsIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Docs select new { id = doc.Id, strVal1 = doc.strVal1, strVal2 = doc.strVal2 }";

        $this->reduce = "from result in results " .
            "group result by result.id " .
            "into g " .
            "let doc = g.FirstOrDefault(x => !string.IsNullOrEmpty(x.strVal1)) " .
            "select new { id = g.Key, strVal1 = doc.strVal1, strVal2 = doc.strVal2 }";

        $this->storeAllFields(FieldStorage::yes());
    }
}
