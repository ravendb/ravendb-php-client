<?php

namespace tests\RavenDB\Test\Querying\Includes\_IncludesTest;

use RavenDB\Documents\DocumentStore;
use tests\RavenDB\RemoteTestBase;

class IncludesTest extends RemoteTestBase
{
    public function testCanUseIncludesWithinMultiLoad(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(self::customer("Daniel Lang"), "users/1");
                $session->store(self::customer("Oren Eini"), "users/2");
                $session->store(self::order("users/1", "1"));
                $session->store(self::order("users/1", "2"));
                $session->store(self::order("users/2", "3"));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $orders = $session->query(Order::class)
                    ->waitForNonStaleResults()
                    ->include("customerId")
                    ->toList();

                $this->assertCount(3, $orders);
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $customerIds = array_map(fn(Order $order) => $order->getCustomerId(), $orders);
                $customers = $session->load(Customer::class, array_values(array_unique($customerIds)));

                $this->assertCount(2, $customers);
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeByPrimaryStringProperty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Customer(), "customers/1");
                $session->store(self::order("customers/1"), "orders/1234");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $order = $session->include("customerId")->load(Order::class, "orders/1234");

                $this->assertNotNull($session->load(Customer::class, $order->getCustomerId()));
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanQueryWithIncludeByPrimaryStringProperty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(self::customer("1"), "customers/1");
                $session->store(self::customer("2"), "customers/2");
                $session->store(self::customer("3"), "customers/3");
                $session->store(self::order("customers/1", null, 200.0), "orders/1234");
                $session->store(self::order("customers/2", null, 50.0), "orders/1235");
                $session->store(self::order("customers/3", null, 300.0), "orders/1236");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $orders = $session->query(Order::class)
                    ->include("customerId")
                    ->whereGreaterThan("totalPrice", 100)
                    ->toList();

                $this->assertCount(2, $orders);

                foreach ($orders as $order) {
                    $this->assertNotNull($session->load(Customer::class, $order->getCustomerId()));
                }

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeByPrimaryListOfStrings(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                foreach (["1", "2", "3"] as $name) {
                    $supplier = new Supplier();
                    $supplier->setName($name);
                    $session->store($supplier);
                }

                $order = new Order();
                $order->setSupplierIds(["suppliers/1-A", "suppliers/2-A", "suppliers/3-A"]);
                $session->store($order, "orders/1234");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $order = $session->include("supplierIds")->load(Order::class, "orders/1234");

                $this->assertCount(3, $order->getSupplierIds());

                foreach ($order->getSupplierIds() as $supplierId) {
                    $this->assertNotNull($session->load(Supplier::class, $supplierId));
                }

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeBySecondaryStringProperty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Customer());

                $referral = new Referral();
                $referral->setCustomerId("customers/1-A");
                $order = new Order();
                $order->setRefferal($referral);
                $session->store($order, "orders/1234");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $order = $session->include("refferal.customerId")->load(Order::class, "orders/1234");

                $this->assertNotNull($session->load(Customer::class, $order->getRefferal()->getCustomerId()));
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeByListOfSecondaryStringProperty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $lineItems = new LineItemList();
                foreach (["1", "2", "3"] as $name) {
                    $product = new Product();
                    $product->setName($name);
                    $session->store($product);

                    $lineItem = new LineItem();
                    $lineItem->setProductId("products/" . $name . "-A");
                    $lineItems->append($lineItem);
                }

                $order = new Order();
                $order->setLineItems($lineItems);
                $session->store($order, "orders/1234");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $order = $session->include("lineItems[].productId")->load(Order::class, "orders/1234");

                $this->assertCount(3, $order->getLineItems());

                foreach ($order->getLineItems() as $lineItem) {
                    $this->assertNotNull($session->load(Product::class, $lineItem->getProductId()));
                }

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeByDenormalizedProperty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Customer(), "customers/1");

                $denormalizedCustomer = new DenormalizedCustomer();
                $denormalizedCustomer->setId("customers/1");
                $order = new OrderWithDenormalizedCustomer();
                $order->setCustomer($denormalizedCustomer);
                $session->store($order, "orders/1234");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $order = $session->include("customer.id")->load(OrderWithDenormalizedCustomer::class, "orders/1234");

                $this->assertNotNull($session->load(Customer::class, $order->getCustomer()->getId()));
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function customer(string $name): Customer
    {
        $customer = new Customer();
        $customer->setName($name);
        return $customer;
    }

    private static function order(string $customerId, ?string $number = null, ?float $totalPrice = null): Order
    {
        $order = new Order();
        $order->setCustomerId($customerId);
        $order->setNumber($number);
        $order->setTotalPrice($totalPrice);
        return $order;
    }
}
