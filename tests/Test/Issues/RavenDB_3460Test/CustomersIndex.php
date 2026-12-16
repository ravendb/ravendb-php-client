<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3460Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class CustomersIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Customers select new { number = doc.number }";
    }
}
