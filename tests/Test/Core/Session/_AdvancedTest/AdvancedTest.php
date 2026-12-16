<?php

namespace tests\RavenDB\Test\Core\Session\_AdvancedTest;

use RavenDB\Documents\Commands\PutDocumentCommand;
use RavenDB\Documents\DocumentStore;
use RavenDB\Exceptions\ConcurrencyException;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\Infrastructure\Entity\Company;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class AdvancedTest extends RemoteTestBase
{
    public function testCanGetChangesInformation(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->assertFalse($session->advanced()->hasChanges());

                $user = new User();
                $user->setId("users/1");
                $user->setName("John");
                $session->store($user);

                $this->assertTrue($session->advanced()->hasChanged($user));
                $this->assertTrue($session->advanced()->hasChanges());

                $session->saveChanges();

                $this->assertFalse($session->advanced()->hasChanged($user));
                $this->assertFalse($session->advanced()->hasChanges());

                $user->setAddressId("addresses/1");
                $this->assertTrue($session->advanced()->hasChanged($user));
                $this->assertTrue($session->advanced()->hasChanges());

                $whatChanged = $session->advanced()->whatChanged();
                $this->assertEquals("addressId", $whatChanged["users/1"][0]->getFieldName());
                $this->assertNull($whatChanged["users/1"][0]->getFieldOldValue());
                $this->assertEquals("addresses/1", $whatChanged["users/1"][0]->getFieldNewValue());

                $session->advanced()->clear();
                $this->assertFalse($session->advanced()->hasChanges());

                $user2 = new User();
                $user2->setId("users/2");
                $user2->setName("John");
                $session->store($user2);
                $session->delete($user2);

                $this->assertTrue($session->advanced()->hasChanged($user2));
                $this->assertTrue($session->advanced()->hasChanges());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseEvict(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeJohn($store);

            $session = $store->openSession();
            try {
                $this->assertEquals(0, $session->advanced()->getNumberOfRequests());

                $session->load(User::class, "users/1");

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $user = $session->load(User::class, "users/1");

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $session->advanced()->evict($user);

                $session->load(User::class, "users/1");

                $this->assertEquals(2, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseClear(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeJohn($store);

            $session = $store->openSession();
            try {
                $this->assertEquals(0, $session->advanced()->getNumberOfRequests());

                $session->load(User::class, "users/1");

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $session->load(User::class, "users/1");

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $session->advanced()->clear();

                $session->load(User::class, "users/1");

                $this->assertEquals(2, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseIsLoaded(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeJohn($store);

            $session = $store->openSession();
            try {
                $this->assertFalse($session->advanced()->isLoaded("users/1"));

                $session->load(User::class, "users/1");

                $this->assertTrue($session->advanced()->isLoaded("users/1"));
                $this->assertFalse($session->advanced()->isLoaded("users/2"));

                $session->advanced()->clear();

                $this->assertFalse($session->advanced()->isLoaded("users/1"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseRefresh(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeJohn($store);

            $session = $store->openSession();
            try {
                $user = $session->load(User::class, "users/1");

                $this->assertNotNull($user);
                $this->assertEquals("John", $user->getName());

                $otherSession = $store->openSession();
                try {
                    $u = $otherSession->load(User::class, "users/1");
                    $u->setName("Jonathan");

                    $otherSession->saveChanges();
                } finally {
                    $otherSession->close();
                }

                $otherSession = $store->openSession();
                try {
                    $u = $otherSession->load(User::class, "users/1");
                    $this->assertEquals("Jonathan", $u->getName());
                } finally {
                    $otherSession->close();
                }

                $user = $session->load(User::class, "users/1");

                $this->assertNotNull($user);
                $this->assertEquals("John", $user->getName());

                $session->advanced()->refresh($user);

                $this->assertNotNull($user);
                $this->assertEquals("Jonathan", $user->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseOptimisticConcurrency(): void
    {
        $entityId = "users/1";

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->assertFalse($session->advanced()->isUseOptimisticConcurrency());
                $session->advanced()->setUseOptimisticConcurrency(true);

                $user = new User();
                $user->setId($entityId);
                $user->setName("User1");
                $session->store($user);
                $session->saveChanges();

                $otherSession = $store->openSession();
                try {
                    $otherUser = $otherSession->load(User::class, $entityId);
                    $otherUser->setName("OtherName");
                    $otherSession->store($otherUser);
                    $otherSession->saveChanges();
                } finally {
                    $otherSession->close();
                }

                $user = $session->load(User::class, "users/1");
                $user->setName("Name");
                $session->store($user);

                try {
                    $session->saveChanges();
                    $this->fail("Expected ConcurrencyException");
                } catch (ConcurrencyException $e) {
                    $this->assertStringContainsString("Optimistic concurrency violation, transaction will be aborted.", $e->getMessage());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseNumberOfRequests(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->assertEquals(0, $session->advanced()->getNumberOfRequests());

                $company = new Company();
                $company->setName("NumberOfRequestsTest");

                $session->store($company);
                $session->saveChanges();
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $company2 = $session->load(Company::class, $company->getId());
                $company2->setName("NumberOfRequestsTest2");
                $session->store($company2);
                $session->saveChanges();
                $this->assertEquals(2, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanUseMaxNumberOfRequestsPerSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->advanced()->setMaxNumberOfRequestsPerSession(2);

                $company = new Company();
                $session->store($company);
                $session->saveChanges();
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());

                $company->setName("1");
                $session->store($company);
                $session->saveChanges();
                $this->assertEquals(2, $session->advanced()->getNumberOfRequests());

                $company->setName("2");
                $session->store($company);

                $this->expectException(IllegalStateException::class);
                $session->saveChanges();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetEtagFor(): void
    {
        $store = $this->getDocumentStore();
        try {
            $store->getRequestExecutor()->execute(new PutDocumentCommand("companies/1", null, $this->companyJson("companies/1")));

            $session = $store->openSession();
            try {
                $company = $session->load(Company::class, "companies/1");
                $changeVector = $session->advanced()->getChangeVectorFor($company);

                $this->assertMatchesRegularExpression('/^[A-Za-z]+:1-/', $changeVector);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanLazilyLoadEntity(): void
    {
        $company1Id = "companies/1";
        $company2Id = "companies/2";

        $store = $this->getDocumentStore();
        try {
            $requestExecutor = $store->getRequestExecutor();
            $requestExecutor->execute(new PutDocumentCommand($company1Id, null, $this->companyJson($company1Id)));
            $requestExecutor->execute(new PutDocumentCommand($company2Id, null, $this->companyJson($company2Id)));

            $session = $store->openSession();
            try {
                $lazyOrder = $session->advanced()->lazily()->load(Company::class, $company1Id);
                $this->assertFalse($lazyOrder->isValueCreated());
                $order = $lazyOrder->getValue();
                $this->assertEquals($company1Id, $order->getId());

                $lazyOrders = $session->advanced()->lazily()->load(Company::class, [$company1Id, $company2Id]);
                $this->assertFalse($lazyOrders->isValueCreated());
                $orders = $lazyOrders->getValue();
                $this->assertCount(2, $orders);
                $this->assertEquals($company1Id, $orders[$company1Id]->getId());
                $this->assertEquals($company2Id, $orders[$company2Id]->getId());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function storeJohn(DocumentStore $store): void
    {
        $session = $store->openSession();
        try {
            $user = new User();
            $user->setId("users/1");
            $user->setName("John");

            $session->store($user);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function companyJson(string $id): array
    {
        return [
            "id" => $id,
            "@metadata" => [
                "@collection" => "Companies",
                "Raven-PHP-Type" => Company::class,
            ],
        ];
    }
}
