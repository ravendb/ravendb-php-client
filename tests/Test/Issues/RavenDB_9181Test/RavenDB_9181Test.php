<?php

namespace tests\RavenDB\Test\Issues\RavenDB_9181Test;

use RavenDB\Documents\Queries\QueryData;
use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\Order;
use tests\RavenDB\RemoteTestBase;

class RavenDB_9181Test extends RemoteTestBase
{
    public function testCan_project_object_to_a_single_field(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $address = new Address();
                $address->setCity("Palo Alto");
                $address->setCountry("USA");

                $order = new Order();
                $order->setCompany("companies/1");
                $order->setFreight(1.5);
                $order->setShipTo($address);
                $session->store($order, "orders/1");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $q1 = $session->query(Order::class)
                    ->selectFields(AddressProjection::class, new QueryData(["shipTo"], ["address"]))
                    ->toList();

                $this->assertNotNull($q1[0]->getAddress());

                $q2 = $session->query(Order::class)
                    ->selectFields(null, "shipTo")
                    ->ofType(Address::class)
                    ->toList();

                $this->assertInstanceOf(Address::class, $q2[0]);
                $this->assertEquals("Palo Alto", $q2[0]->getCity());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
