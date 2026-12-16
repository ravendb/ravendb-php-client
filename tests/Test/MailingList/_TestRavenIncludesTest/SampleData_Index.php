<?php

namespace tests\RavenDB\Test\MailingList\_TestRavenIncludesTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class SampleData_Index extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.SampleDatas select new { doc.name }";
    }
}
