<?php

namespace tests\RavenDB\Test\Client\Streaming\_QueryStreamingTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;
use RavenDB\Documents\Indexes\FieldStorage;

class Users_ByName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from u in docs.Users select new { name = u.name, lastName = u.lastName.Boost(10) }";

        $this->index('name', FieldIndexing::search());
        $this->suggestion('name');
        $this->analyze('name', 'Lucene.Net.Analysis.SimpleAnalyzer');
        $this->store('name', FieldStorage::yes());
    }
}
