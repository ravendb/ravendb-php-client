<?php

namespace tests\RavenDB\Test\MailingList\_AlexanderZeitlerTest;

use tests\RavenDB\RemoteTestBase;

class AlexanderZeitlerTest extends RemoteTestBase
{
    public function testItShouldBeFound(): void
    {
        $store = $this->getDocumentStore();
        try {
            $customer = new Customer();
            $customer->setName("ALFKI");

            $session = $store->openSession();
            try {
                $session->store($customer);
                $session->saveChanges();

                $order = new Order();
                $order->setCustomerId($customer->getId());
                $order->setTotalPrice(200);
                $session->store($order);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $order = $session->include("customerId")->load(Order::class, $order->getId());

                $customer = $session->load(Customer::class, $order->getCustomerId());
                $this->assertNotNull($customer);
                $this->assertEquals("ALFKI", $customer->getName());
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $orders = $session->query(Order::class)
                    ->include("customerId")
                    ->whereGreaterThan("totalPrice", 100)
                    ->toList();

                $this->assertCount(1, $orders);

                foreach ($orders as $order1) {
                    $this->assertNotNull($session->load(Customer::class, $order1->getCustomerId()));
                }
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
