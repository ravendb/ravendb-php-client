<?php

namespace tests\RavenDB\Test\MailingList\_IdComesBackLowerCaseTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class Product_AvailableForSale3 extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from p in docs.Products select new { p.name, p.brand, Any = new object[] { p.name, p.brand } }";
    }
}
