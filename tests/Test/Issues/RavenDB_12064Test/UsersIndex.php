<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12064Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UsersIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { user.name }";
    }

    public function getIndexName(): string
    {
        return "indexes/users/default";
    }
}
