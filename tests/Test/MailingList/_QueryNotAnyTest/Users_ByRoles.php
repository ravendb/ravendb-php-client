<?php

namespace tests\RavenDB\Test\MailingList\_QueryNotAnyTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Users_ByRoles extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { RoleType = user.roles.Select(x => x.type) }";
    }
}
