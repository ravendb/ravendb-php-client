<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3973Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class EntityIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from e in docs.Entity3973s select new { e.organizationId, e.historyCode, e.caseId }";
    }
}
