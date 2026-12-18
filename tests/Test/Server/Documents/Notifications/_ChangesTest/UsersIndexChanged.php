<?php

namespace tests\RavenDB\Test\Server\Documents\Notifications\_ChangesTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UsersIndexChanged extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from user in docs.Users "
            . "select new { user.name, user.lastName, user.age, user.addressId, user.id }";
    }

    public function getIndexName(): string
    {
        return "Users/All";
    }
}
