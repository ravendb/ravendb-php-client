<?php

namespace tests\RavenDB\Test\MailingList\_LazyStatsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UserByFirstName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { user.firstName }";
    }
}
