<?php

namespace tests\RavenDB\Test\MailingList\_Linmouhong2Test;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;
use RavenDB\Documents\Indexes\FieldIndexing;

class ProductIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from p in docs.Products select new { p.id, p.name, Category_Id = p.category.id, Category_Name = p.category.name }";

        $this->index("name", FieldIndexing::search());
    }
}
