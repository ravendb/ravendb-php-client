<?php

namespace tests\RavenDB\Test\MailingList\_LuceneSearchSampleTest;

use RavenDB\Documents\Indexes\AbstractMultiMapIndexCreationTask;

class SampleSearchIndex extends AbstractMultiMapIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->addMap("from sm in docs.SampleModel2s select new { Id = Id(sm), nullableInt = (int?)null }");
        $this->addMap("from sm in docs.SampleModels select new { Id = Id(sm), nullableInt = sm.nullableInt }");

        $this->reduce = "from result in results group result by new { result.Id } into gr select new { Id = gr.Key.Id, nullableInt = gr.Select(x => x.nullableInt).OrderBy(x => x).FirstOrDefault(x => x != null) }";
    }
}
