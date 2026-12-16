<?php

namespace tests\RavenDB\Test\Issues\RavenDB_22948Test;

use tests\RavenDB\RemoteTestBase;

class RavenDB_22948Test extends RemoteTestBase
{
    public function testRavenDB_22948_Pass(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $customer = new Customer();
                $customer->setId("Customer-1");
                $customer->setName("My Customer");
                $session->store($customer);

                $order = new Order();
                $order->setId("Order-2");
                $order->setCustomerId($customer->getId());
                $order->setTotalPrice(100.00);
                $session->store($order);
                $session->saveChanges();

                $queriedOrder = $session->query(Order::class)
                    ->include("customerId")
                    ->whereEquals("id()", $order->getId())
                    ->singleOrDefault();

                $loadedCustomer = $session->load(Customer::class, $queriedOrder->getCustomerId());

                $this->assertEquals($customer->getId(), $loadedCustomer->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
