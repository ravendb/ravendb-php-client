<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13869Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UsersIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { user.name }";
    }
}
