<?php

namespace tests\RavenDB\Test\Bugs\_CustomizingIndexQueryTest;

use RavenDB\Documents\Indexes\AbstractIndexCreationTask;

class PurchaseHistoryIndex extends AbstractIndexCreationTask
{
    public function __construct()
    {
        parent::__construct();

        $this->map = "from doc in docs.Shipments from product in doc.items select new { userId = doc.userId, productId = product.productId }";
    }
}
