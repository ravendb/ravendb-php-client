<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3285Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class IndexEmployee extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from employee in docs.Employees select new { employee.firstName, employeeHomeAddress = employee.homeAddress }";
    }
}
