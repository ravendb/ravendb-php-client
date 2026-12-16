<?php

namespace tests\RavenDB\Test\Issues\RavenDB_4903Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UserByReverseName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { name = user.name.Reverse() }";
    }
}
