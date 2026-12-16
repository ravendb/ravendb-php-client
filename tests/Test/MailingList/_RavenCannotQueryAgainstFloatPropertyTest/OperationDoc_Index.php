<?php

namespace tests\RavenDB\Test\MailingList\_RavenCannotQueryAgainstFloatPropertyTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class OperationDoc_Index extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from op in docs.OperationDocs select new { op.quantity }";
    }
}
