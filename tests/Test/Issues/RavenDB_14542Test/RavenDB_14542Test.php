<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14542Test;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14542Test extends RemoteTestBase
{
    public function testQueryShouldQuoteCollectionName(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->validate($store, "Core/Order", "Core/Order");
            $this->validate($store, "1234", "1234");
        } finally {
            $store->close();
        }
    }

    private function validate(DocumentStoreInterface $store, string $collectionName, string $expectedCollectionName): void
    {
        $session = $store->openSession();
        try {
            $query = $session->query(Order::class, Query::collection($collectionName));

            $this->assertEquals("from '" . $expectedCollectionName . "'", $query->toString());
            $this->assertCount(0, $query->toList());
        } finally {
            $session->close();
        }
    }
}
