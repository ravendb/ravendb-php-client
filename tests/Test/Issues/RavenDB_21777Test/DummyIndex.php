<?php

namespace tests\RavenDB\Test\Issues\RavenDB_21777Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DummyIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from entity in docs.Entities from member in entity.members select new { entity.name, members_userId = member.userId, members_role = member.role, members_value = member.value }";
    }
}
