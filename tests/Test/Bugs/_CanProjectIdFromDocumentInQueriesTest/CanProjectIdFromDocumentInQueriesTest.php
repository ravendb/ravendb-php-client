<?php

namespace tests\RavenDB\Test\Bugs\_CanProjectIdFromDocumentInQueriesTest;

use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use RavenDB\Documents\Queries\Query;
use tests\RavenDB\RemoteTestBase;

class CanProjectIdFromDocumentInQueriesTest extends RemoteTestBase
{
    public function testSelectIdFromDocumentWithIndexedQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("AmazingIndex");
            $indexDefinition->setMaps(["from doc in docs.Shipments select new { Id = Id(doc) }"]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $session = $store->openSession();
            try {
                $this->storeShipment($store);

                /** @var Shipment $shipment */
                $shipment = $session->query(Shipment::class, Query::index("AmazingIndex"))
                    ->waitForNonStaleResults()
                    ->selectFields(Shipment::class, "id", "name")
                    ->take(1)
                    ->singleOrDefault();

                $this->assertNotNull($shipment->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSelectIdFromDocumentWithDynamicQuery(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeShipment($store);

            $session = $store->openSession();
            try {
                /** @var Shipment $shipment */
                $shipment = $session->query(Shipment::class)
                    ->waitForNonStaleResults()
                    ->selectFields(Shipment::class, "id", "name")
                    ->singleOrDefault();

                $this->assertNotNull($shipment->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeShipment(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $shipment = new Shipment();
            $shipment->setId("shipment1");
            $shipment->setName("Some shipment");
            $session->store($shipment);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
