<?php

namespace tests\RavenDB\Test\Issues\RavenDB_3864Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\IndexDefinition;

class CustomIdInIndexCreationTask extends AbstractIndexCreationTask
{
    public static bool $testFailed = false;

    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Datas select new { doc.customId }";
    }

    public function createIndexDefinition(): IndexDefinition
    {
        if ($this->conventions == null) {
            self::$testFailed = true;
        }

        return parent::createIndexDefinition();
    }
}
