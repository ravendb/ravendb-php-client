<?php

namespace tests\RavenDB\Test\Client\Streaming\_StreamingTestsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class UserIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from u in docs.UserFulls select new { u.name }";
    }
}
