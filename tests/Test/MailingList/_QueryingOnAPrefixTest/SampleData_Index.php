<?php

namespace tests\RavenDB\Test\MailingList\_QueryingOnAPrefixTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class SampleData_Index extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.SampleDatas select new { doc.name }";

        $this->index("name", FieldIndexing::search());
    }
}
