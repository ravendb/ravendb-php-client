<?php

namespace tests\RavenDB\Test\Issues\RavenDB_5615Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Users_ByCity extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { user.address.city }";
    }
}
