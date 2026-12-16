<?php

namespace tests\RavenDB\Test\Issues\RavenDB_8646Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class ReduceMeByTag extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.ReduceMes select new { doc.tag, doc.amount }";

        $this->reduce = "from r in results " .
            "group r by r.tag into g " .
            "select new { tag = g.Key, amount = g.Sum(x => x.amount) }";
    }
}
