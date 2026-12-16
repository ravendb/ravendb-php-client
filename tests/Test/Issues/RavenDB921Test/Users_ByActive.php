<?php

namespace tests\RavenDB\Test\Issues\RavenDB921Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Users_ByActive extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = 'from u in docs.Users select new { u.active }';
    }
}
