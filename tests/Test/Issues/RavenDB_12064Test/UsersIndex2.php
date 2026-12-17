<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12064Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;
use RavenDB\Documents\Indexes\FieldStorage;

class UsersIndex2 extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users select new { user.name, user.friend }";

        $this->store("friend", FieldStorage::yes());
        $this->index("friend", FieldIndexing::no());
    }

    public function getIndexName(): string
    {
        return "indexes/users/default2";
    }
}
