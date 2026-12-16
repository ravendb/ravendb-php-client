<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3314Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\IndexPriority;

class SampleIndex1 extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from employee in docs.Employees select new { employee.name, employee.address }";
        $this->setPriority(IndexPriority::high());
    }
}
