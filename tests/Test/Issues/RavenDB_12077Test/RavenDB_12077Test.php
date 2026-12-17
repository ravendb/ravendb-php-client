<?php

namespace tests\RavenDB\Test\Issues\RavenDB_12077Test;

use tests\RavenDB\Infrastructure\CreateSampleDataOperation;
use tests\RavenDB\Infrastructure\Orders\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12077Test extends RemoteTestBase
{
    public function testCanProjectSingleCollectionProperty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->maintenance()->send(new CreateSampleDataOperation());

            $session = $store->openSession();
            try {
                $queryResult = $session->query(Order::class)
                    ->whereEquals("id", "orders/825-A")
                    ->selectFields(null, "Lines")
                    ->toArray();

                $this->assertCount(1, $queryResult);
                $this->assertCount(4, $queryResult[0]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
