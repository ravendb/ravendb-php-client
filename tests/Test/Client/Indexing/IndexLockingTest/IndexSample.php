<?php

namespace tests\RavenDB\Test\Client\Indexing\IndexLockingTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class IndexSample extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from contact in docs.Contacts select new { contact.firstName, primaryEmail_EmailAddress = contact.primaryEmail.email }";
    }
}
