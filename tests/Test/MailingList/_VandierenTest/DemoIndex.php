<?php

namespace tests\RavenDB\Test\MailingList\_VandierenTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class DemoIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from file in docs.DemoObjects select new { file.id, file.hash }";
    }
}
