<?php

namespace tests\RavenDB\Test\Corax\RavenDB_26236Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DocumentIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Documents select new { doc.name, doc.intValue, doc.doubleValue, doc.toIgnore, location = doc.location == null ? null : CreateSpatialField(doc.location.latitude, doc.location.longitude) }";
    }
}
