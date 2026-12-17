<?php

namespace tests\RavenDB\Test\Issues\RDoc_662Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class Employees_Query extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from employee in docs.Employees select new { Query = new[] { employee.FirstName, employee.LastName, employee.Title, employee.Address.City } }";

        $this->index("Query", FieldIndexing::search());
    }
}
