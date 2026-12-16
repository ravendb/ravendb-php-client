<?php

namespace tests\RavenDB\Test\MailingList\_WhereInTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class PersonsNotAnalyzed extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from o in docs.People select new { o.name }";

        $this->index("name", FieldIndexing::exact());
    }
}
