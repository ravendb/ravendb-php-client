<?php

namespace tests\RavenDB\Test\Issues\RavenDB_17157Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UsersIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();
        $this->map = "from user in docs.Users select new { MyName = user.name }";
    }
}
