<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9481Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldStorage;

class DocsIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from order in docs.Docs select new { order.intVal, order.dateVal, order.dateValNullable }";

        $this->storeAllFields(FieldStorage::yes());
    }
}
