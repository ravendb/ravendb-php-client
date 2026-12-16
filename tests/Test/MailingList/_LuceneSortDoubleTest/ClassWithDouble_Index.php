<?php

namespace tests\RavenDB\Test\MailingList\_LuceneSortDoubleTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class ClassWithDouble_Index extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.ClassWithDoubles select new { doc.rating }";
    }
}
