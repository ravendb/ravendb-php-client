<?php

namespace tests\RavenDB\Test\Issues\RavenDB1261Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class StudentIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = 'from s in docs.Students select new { s.email }';
    }
}
