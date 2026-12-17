<?php

namespace tests\RavenDB\Test\Querying\Core\Entities;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;
use RavenDB\Documents\Indexes\FieldStorage;

class Users_ByName_WithoutBoosting extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from u in docs.Users select new { u.name, u.lastName }";

        $this->index("name", FieldIndexing::search());
        $this->suggestion("name");
        $this->analyze("name", "Lucene.Net.Analysis.SimpleAnalyzer");
        $this->store("name", FieldStorage::yes());
    }
}
