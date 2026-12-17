<?php

namespace tests\RavenDB\Test\Querying\Linq\_InTest;

use RavenDB\Documents\Indexes\AbstractMultiMapIndexCreationTask;

class SearchableElements extends AbstractMultiMapIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();
        $this->addMap("from doc in docs.Documents select new { permittedUsers = new object[] { doc.ownerId, doc.permittedUsers } }");
    }
}
