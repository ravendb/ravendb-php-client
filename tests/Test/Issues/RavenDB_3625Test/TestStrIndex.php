<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3625Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class TestStrIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Datas select new { doc.Str }";
    }
}
