<?php

namespace tests\RavenDB\Test\Issues;

use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\Infrastructure\Entity\OrderLine;
use tests\RavenDB\Infrastructure\Entity\OrderLineList;
use tests\RavenDB\RemoteTestBase;

class RavenDB_12233Test extends RemoteTestBase
{
    public function testFailingTest_BulkInsert(): void
    {
        $productName = "\0";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                for ($i = 0; $i < 500; $i++) {
                    $lines = new OrderLineList();
                    for ($j = 0; $j < 2; $j++) {
                        $line = new OrderLine();
                        $line->setProduct('products/' . $i);
                        $line->setProductName($productName);
                        $lines->append($line);
                    }

                    $order = new Order();
                    $order->setCompany('companies/' . $i);
                    $order->setEmployee('employee/' . $i);
                    $order->setLines($lines);
                    $session->store($order);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $count = 0;
            $session = $store->openSession();
            try {
                foreach ($session->advanced()->streamStartingWith(Order::class, 'orders/') as $result) {
                    foreach ($result->getDocument()->getLines() as $line) {
                        $this->assertSame($productName, $line->getProductName());
                    }
                    $count++;
                }
            } finally {
                $session->close();
            }
            $this->assertEquals(500, $count);
        } finally {
            $store->close();
        }
    }
}
