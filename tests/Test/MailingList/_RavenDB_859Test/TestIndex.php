<?php

namespace tests\RavenDB\Test\MailingList\_RavenDB_859Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class TestIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from foo in docs.Foos from bar in foo.bars select new { id = bar.id, count = 1 }";

        $this->reduce = "from result in results group result by result.id into g select new { id = g.Key, count = g.Sum(x => x.count) }";
    }
}
