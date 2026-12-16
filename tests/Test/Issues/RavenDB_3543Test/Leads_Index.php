<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3543Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Leads_Index extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Leads select new { doc.status, status_value = doc.status.value }";
    }
}
