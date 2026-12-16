<?php

namespace tests\RavenDB\Test\MailingList\_GeorgiosdTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class OrgIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from org in docs.Orgs select new { Sectors_Id = org.sectors.Select(s => s.id) }";
    }
}
