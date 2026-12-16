<?php

namespace tests\RavenDB\Test\Client\Streaming\_QueryStreamingTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;
use RavenDB\Documents\Indexes\FieldStorage;
use RavenDB\Documents\Indexes\SearchEngineType;

class Users_ByName_WithoutBoosting extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from u in docs.Users select new { name = u.name, lastName = u.lastName }";

        $this->index('name', FieldIndexing::search());
        $this->suggestion('name');
        $this->analyze('name', 'Lucene.Net.Analysis.SimpleAnalyzer');
        $this->store('name', FieldStorage::yes());

        $this->setSearchEngineType(SearchEngineType::corax());
    }
}
