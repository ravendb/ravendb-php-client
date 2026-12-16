<?php

namespace tests\RavenDB\Test\MailingList\_WallaceTurnerTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class DataResult_ByAddress extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.DataResults select new { lastModified = doc.lastModified, address = doc.address, suburb = doc.suburb, state = doc.state }";

        $this->index("address", FieldIndexing::search());
    }
}
