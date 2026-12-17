<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class UserSearchIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();
        $this->map = 'from doc in docs.Users select new { doc.name, doc.age, doc.info, doc.active }';
        $this->index('name', FieldIndexing::search());
    }
}
