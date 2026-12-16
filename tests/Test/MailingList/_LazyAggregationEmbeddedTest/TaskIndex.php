<?php

namespace tests\RavenDB\Test\MailingList\_LazyAggregationEmbeddedTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class TaskIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from task in docs.Tasks select new { task.assigneeId }";
    }
}
