<?php

namespace tests\RavenDB\Test\MailingList\_LazyEncodingTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UserIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from u in docs.Users select new { u.name, u.admin }";
    }
}
