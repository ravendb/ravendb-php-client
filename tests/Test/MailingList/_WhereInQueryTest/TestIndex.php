<?php

namespace tests\RavenDB\Test\MailingList\_WhereInQueryTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class TestIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.TestDocuments select new { doc.firstName, doc.lastName }";
    }
}
