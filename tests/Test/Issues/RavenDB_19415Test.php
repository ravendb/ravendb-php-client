<?php

namespace tests\RavenDB\Test\Issues;

use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19415Test extends RemoteTestBase
{
    public function testCanAddAllCountersViaInclude(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $order = new Order();
                $order->setId("orders/1-A");
                $session->store($order);
                $session->countersFor("orders/1-A")->increment("JustExample", 15);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $query = $session->query(Order::class)
                    ->whereEquals("id", "orders/1-A")
                    ->include(function ($i) {
                        $i->includeAllCounters();
                    });

                $this->assertEquals("from 'Orders' where id() = \$p0 include counters()", $query->toString());
                $this->assertCount(1, $session->countersFor("orders/1-A")->getAll());
                $this->assertEquals(1, $query->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
