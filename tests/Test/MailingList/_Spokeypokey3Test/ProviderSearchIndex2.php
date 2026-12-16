<?php

namespace tests\RavenDB\Test\MailingList\_Spokeypokey3Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class ProviderSearchIndex2 extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from p in docs.Providers from c in (p.categories).DefaultIfEmpty() from po in (p.practiceOffices).DefaultIfEmpty() select new { p.name, Categories_Name = c.name, PracticeOffices_Name = po.name }";
    }
}
