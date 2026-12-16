<?php

namespace tests\RavenDB\Test\Issues\RavenDB_6345Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class SomeClassIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.SomeClasses select new { doc.culture, doc.modelId, doc.catalogId }";
    }
}
