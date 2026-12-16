<?php

namespace tests\RavenDB\Test\Client\_IncludesTest;

use RavenDB\Documents\DocumentStoreInterface;
use tests\RavenDB\Infrastructure\Entity\Address;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class IncludesTest extends RemoteTestBase
{
    public function testCanLoadWithInclude(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUserWithAddress($store);

            for ($i = 0; $i < 2; $i++) {
                $session = $store->openSession();
                try {
                    $user = $session->include("addressId")->load(User::class, "users/1-A");

                    self::assertEquals(1, $session->advanced()->getNumberOfRequests());

                    $address = $session->load(Address::class, $user->getAddressId());

                    self::assertEquals(1, $session->advanced()->getNumberOfRequests());
                    self::assertNotNull($address);
                    self::assertEquals("London", $address->getCity());
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    public function testCanLoadWithIncludeUsingIIncludeBuilder(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUserWithAddress($store);

            $session = $store->openSession();
            try {
                $user = $session->load(User::class, "users/1-A", function ($i) {
                    $i->includeDocuments("addressId");
                });

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());

                $address = $session->load(Address::class, $user->getAddressId());

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
                self::assertNotNull($address);
                self::assertEquals("London", $address->getCity());
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $user = $session->include("addressId")->load(User::class, "users/1-A");

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());

                $address = $session->load(Address::class, $user->getAddressId());

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
                self::assertNotNull($address);
                self::assertEquals("London", $address->getCity());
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
            $this->storeOrderWithCustomer($store);

            $session = $store->openSession();
            try {
                $order = $session->include("customerId")->load(Order::class, "orders/1234");

                $cust = $session->load(Customer::class, $order->getCustomerId());

                self::assertNotNull($cust);
                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeByPrimaryStringPropertyUsingIIncludeBuilder(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderWithCustomer($store);

            $session = $store->openSession();
            try {
                $order = $session->load(Order::class, "orders/1234", function ($i) {
                    $i->includeDocuments("customerId");
                });

                $cust = $session->load(Customer::class, $order->getCustomerId());

                self::assertNotNull($cust);
                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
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
            $this->storeOrderWithSuppliers($store);

            $session = $store->openSession();
            try {
                $order = $session->include("supplierIds")->load(Order::class, "orders/1234");

                self::assertCount(3, $order->getSupplierIds());

                foreach ($order->getSupplierIds() as $supplierId) {
                    $supp = $session->load(Supplier::class, $supplierId);
                    self::assertNotNull($supp);
                }

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeByPrimaryListOfStringsUsingIIncludeBuilder(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderWithSuppliers($store);

            $session = $store->openSession();
            try {
                $order = $session->load(Order::class, "orders/1234", function ($i) {
                    $i->includeDocuments("supplierIds");
                });

                self::assertCount(3, $order->getSupplierIds());

                foreach ($order->getSupplierIds() as $supplierId) {
                    $supp = $session->load(Supplier::class, $supplierId);
                    self::assertNotNull($supp);
                }

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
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
            $this->storeOrderWithReferral($store);

            $session = $store->openSession();
            try {
                $order = $session->include("refferal.customerId")->load(Order::class, "orders/1234");

                $referrer = $session->load(Customer::class, $order->getRefferal()->getCustomerId());

                self::assertNotNull($referrer);
                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeBySecondaryStringPropertyUsingIIncludeBuilder(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderWithReferral($store);

            $session = $store->openSession();
            try {
                $order = $session->load(Order::class, "orders/1234", function ($i) {
                    $i->includeDocuments("refferal.customerId");
                });

                $referrer = $session->load(Customer::class, $order->getRefferal()->getCustomerId());

                self::assertNotNull($referrer);
                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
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
            $this->storeOrderWithLineItems($store);

            $session = $store->openSession();
            try {
                $order = $session->include("lineItems[].productId")->load(Order::class, "orders/1234");

                foreach ($order->getLineItems() as $lineItem) {
                    $product = $session->load(Product::class, $lineItem->getProductId());
                    self::assertNotNull($product);
                }

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeByListOfSecondaryStringPropertyUsingIIncludeBuilder(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeOrderWithLineItems($store);

            $session = $store->openSession();
            try {
                $order = $session->load(Order::class, "orders/1234", function ($i) {
                    $i->includeDocuments("lineItems[].productId");
                });

                foreach ($order->getLineItems() as $lineItem) {
                    $product = $session->load(Product::class, $lineItem->getProductId());
                    self::assertNotNull($product);
                }

                self::assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanIncludeNestedDictionaryValuesProperty(): void
    {
        $store = $this->getDocumentStore();
        try {
            $userId1 = "users/1";
            $userId2 = "users/2";

            $session = $store->openSession();
            try {
                $user1 = new User();
                $user1->setName("name1");
                $user1->setAge(1);
                $session->store($user1, $userId1);

                $user2 = new User();
                $user2->setName("name2");
                $user2->setAge(1);
                $session->store($user2, $userId2);

                $idClass1 = new IdClass();
                $idClass1->setUserId($userId1);
                $idClass2 = new IdClass();
                $idClass2->setUserId($userId2);

                $test = new Dictionary();
                $test->setDictionaryByUserId([$userId1 => $idClass1, $userId2 => $idClass2]);

                $session->store($test);
                $testId = $test->getId();

                $session->saveChanges();
            } finally {
                $session->close();
            }

            for ($i = 0; $i < 2; $i++) {
                $session = $store->openSession();
                try {
                    $test = $session->include("dictionaryByUserId[].userId")->load(Dictionary::class, $testId);

                    self::assertNotNull($test);

                    self::assertEquals(1, $session->advanced()->getNumberOfRequests());

                    $session->load(User::class, $userId1);
                    $session->load(User::class, $userId2);

                    self::assertEquals(1, $session->advanced()->getNumberOfRequests());
                } finally {
                    $session->close();
                }
            }
        } finally {
            $store->close();
        }
    }

    private function storeUserWithAddress(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $address = new Address();
            $address->setCity("London");
            $address->setCountry("UK");
            $session->store($address);

            $user = new User();
            $user->setName("Adam");
            $user->setAddressId($session->advanced()->getDocumentId($address));
            $session->store($user);

            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function storeOrderWithCustomer(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $customer = new Customer();
            $customer->setId("customers/1");
            $session->store($customer);

            $order = new Order();
            $order->setCustomerId("customers/1");
            $session->store($order, "orders/1234");

            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function storeOrderWithSuppliers(DocumentStoreInterface $store): void
    {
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
    }

    private function storeOrderWithReferral(DocumentStoreInterface $store): void
    {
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
    }

    private function storeOrderWithLineItems(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            foreach (["1", "2", "3"] as $name) {
                $product = new Product();
                $product->setName($name);
                $session->store($product);
            }

            $lineItems = new LineItemList();
            foreach (["products/1-A", "products/2-A", "products/3-A"] as $productId) {
                $lineItem = new LineItem();
                $lineItem->setProductId($productId);
                $lineItems->append($lineItem);
            }

            $order = new Order();
            $order->setLineItems($lineItems);
            $session->store($order, "orders/1234");

            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
