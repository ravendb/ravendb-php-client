<?php

namespace tests\RavenDB\Test\Querying\Linq\_UsingRavenQueryProviderTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UserIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();
        $this->map = 'from doc in docs.Users select new { doc.name, doc.age, doc.info, doc.active, doc.created }';
    }
}
