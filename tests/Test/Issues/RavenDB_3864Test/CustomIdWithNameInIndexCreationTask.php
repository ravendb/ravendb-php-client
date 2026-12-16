<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3864Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\IndexDefinition;

class CustomIdWithNameInIndexCreationTask extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Datas select new { doc.customId, doc.name }";
    }

    public function createIndexDefinition(): IndexDefinition
    {
        if ($this->conventions == null) {
            CustomIdInIndexCreationTask::$testFailed = true;
        }

        return parent::createIndexDefinition();
    }
}
