<?php

namespace tests\RavenDB\Test\MailingList\_NullableSortingTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class Blog_Search extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from b in docs.Blogs select new { b.price }";

        $this->index("price", FieldIndexing::default());
    }
}
