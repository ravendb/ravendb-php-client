<?php

namespace tests\RavenDB\Test\MailingList\_StifTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class MyDocIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from lm in docs.MyDocs select new { lm.message, IsChange = (lm.type & 2) == 2 }";

        $this->analyze("message", "Lucene.Net.Analysis.Standard.StandardAnalyzer, Lucene.Net");
    }
}
