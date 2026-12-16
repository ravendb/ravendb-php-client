<?php

namespace tests\RavenDB\Test\MailingList\_SkippedResultsTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class NestedPropertyIndex1 extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from p in docs.Providers from c in p.categories select new { p.name, p.zip, Categories_Name = c.name, Categories_EffectiveFrom = c.effectiveFrom, Categories_EffectiveThrough = c.effectiveThrough }";
    }
}
