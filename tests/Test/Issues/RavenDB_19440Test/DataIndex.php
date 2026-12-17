<?php

namespace tests\RavenDB\Test\Issues\RavenDB_19440Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DataIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from i in docs.Datas select new { name = i.name }";
    }
}
