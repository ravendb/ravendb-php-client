<?php

namespace tests\RavenDB\Test\Client\Indexing\IndexesTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Users_ByName extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { user.name }";
    }
}
