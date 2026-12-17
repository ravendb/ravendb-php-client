<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3401Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Customers_ByName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from customer in docs.Customers select new { customer.name }";
    }
}
