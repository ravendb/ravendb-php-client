<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9723Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Users_ByName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { user.name }";
    }
}
