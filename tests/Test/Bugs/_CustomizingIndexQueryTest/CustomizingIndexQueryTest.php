<?php

namespace tests\RavenDB\Test\Bugs\_CustomizingIndexQueryTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\RemoteTestBase;

class CustomizingIndexQueryTest extends RemoteTestBase
{
    public function testCanSkipTransformResults(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createData($store);

            $session = $store->openSession();
            try {
                /** @var Shipment $shipment */
                $shipment = $session->query(Shipment::class, PurchaseHistoryIndex::class)
                    ->waitForNonStaleResults()
                    ->single();

                $this->assertEquals("Hadera", $shipment->getDestination()->getTown());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanSkipTransformResultsLucene(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->createData($store);

            $session = $store->openSession();
            try {
                /** @var Shipment $shipment */
                $shipment = $session->advanced()->documentQuery(Shipment::class, PurchaseHistoryIndex::class)
                    ->waitForNonStaleResults()
                    ->single();

                $this->assertEquals("Hadera", $shipment->getDestination()->getTown());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function createData(DocumentStoreInterface $store): void
    {
        (new PurchaseHistoryIndex())->execute($store);

        $session = $store->openSession();
        try {
            $items = [];
            foreach (["products/123", "products/312", "products/243"] as $productId) {
                $item = new ShipmentItem();
                $item->setProductId($productId);
                $items[] = $item;
            }

            $destination = new Address();
            $destination->setTown("Hadera");

            $shipment = new Shipment();
            $shipment->setUserId("users/ayende");
            $shipment->setItems($items);
            $shipment->setDestination($destination);

            $session->store($shipment);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
