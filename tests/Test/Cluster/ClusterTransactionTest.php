<?php

namespace tests\RavenDB\Test\Cluster;

use RavenDB\Exceptions\CompareExchangeInvalidKeyException;
use RavenDB\Exceptions\RavenException;
use RavenDB\Documents\Indexes\IndexDefinition;
use RavenDB\Documents\Operations\CompareExchange\GetCompareExchangeValueOperation;
use RavenDB\Documents\Operations\CompareExchange\PutCompareExchangeValueOperation;
use RavenDB\Documents\Operations\Indexes\PutIndexesOperation;
use tests\RavenDB\Infrastructure\Orders\Company;
use Throwable;
use Exception;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Infrastructure\Entity\User;
use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Exceptions\IllegalStateException;
use RavenDB\Documents\Session\TransactionMode;

class ClusterTransactionTest extends RemoteTestBase
{
    public function testCannotManipulateAtomicGuardViaClusterWideSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $sessionOptions = new SessionOptions();
            $sessionOptions->setTransactionMode(TransactionMode::clusterWide());

            $session = $store->openSession($sessionOptions);
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("rvn-atomic/users/2", "foo");

                $this->expectException(CompareExchangeInvalidKeyException::class);
                $this->expectExceptionMessage("You cannot manipulate the atomic guard 'rvn-atomic/users/2' via the cluster-wide session");
                $session->saveChanges();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanCreateClusterTransactionRequest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $user1 = new User();
            $user1->setName("Karmel");

            $user3 = new User();
            $user3->setName("Indych");

            $sessionOptions = new SessionOptions();
            $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
            $sessionOptions->setDisableAtomicDocumentWritesInClusterWideTransaction(true);

            $session = $store->openSession($sessionOptions);
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ayende", $user1);
                $session->store($user3, "foo/bar");
                $session->saveChanges();

                /** @var User $user */
                $user = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, "usernames/ayende")->getValue();
                $this->assertEquals($user1->getName(), $user->getName());

                $user = $session->load(User::class, "foo/bar");
                $this->assertEquals($user3->getName(), $user->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanDeleteCompareExchangeValue(): void
    {
        $store = $this->getDocumentStore();
        try {
            $user1 = new User();
            $user1->setName("Karmel");

            $user3 = new User();
            $user3->setName("Indych");

            $sessionOptions = new SessionOptions();
            $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
            $sessionOptions->setDisableAtomicDocumentWritesInClusterWideTransaction(true);

            $session = $store->openSession($sessionOptions);
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ayende", $user1);
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/marcin", $user3);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession($sessionOptions);
            try {
                $compareExchangeValue = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, "usernames/ayende");
                $this->assertNotNull($compareExchangeValue);
                $session->advanced()->clusterTransaction()->deleteCompareExchangeValue($compareExchangeValue);

                $compareExchangeValue2 = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, "usernames/marcin");
                $this->assertNotNull($compareExchangeValue2);
                $session->advanced()->clusterTransaction()->deleteCompareExchangeValue("usernames/marcin", $compareExchangeValue2->getIndex());

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession($sessionOptions);
            try {
                $compareExchangeValue = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, "usernames/ayende");
                $compareExchangeValue2 = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, "usernames/marcin");

                $this->assertNull($compareExchangeValue);
                $this->assertNull($compareExchangeValue2);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testTestSessionSequance(): void
    {
        $store = $this->getDocumentStore();
        try {
            $user1 = new User();
            $user1->setName("Karmel");

            $user2 = new User();
            $user2->setName("Indych");

            $sessionOptions = new SessionOptions();
            $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
            $sessionOptions->setDisableAtomicDocumentWritesInClusterWideTransaction(true);

            $session = $store->openSession($sessionOptions);
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ayende", $user1);
                $session->store($user1, "users/1");
                $session->saveChanges();

                $value = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, "usernames/ayende");
                $value->setValue($user2);

                $session->store($user2, "users/2");
                $user1->setAge(10);
                $session->store($user1, "users/1");
                $session->saveChanges();

                $session->delete("users/2");
                $session->saveChanges();

                $this->expectNotToPerformAssertions();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testThrowOnUnsupportedOperations(): void
    {
        $store = $this->getDocumentStore();
        try {
            $sessionOptions = new SessionOptions();
            $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
            $sessionOptions->setDisableAtomicDocumentWritesInClusterWideTransaction(true);

            $session = $store->openSession($sessionOptions);
            try {
                $attachmentStream = implode(array_map("chr", [1, 2, 3]));
                $session->advanced()->attachments()->store("asd", "test", $attachmentStream);

                $this->expectException(RavenException::class);
                $session->saveChanges();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testThrowOnInvalidTransactionMode(): void
    {
        $user1 = new User();
        $user1->setName("Karmel");

        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                try {
                    $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ayende", $user1);
                    throw new Exception('It should throw exception before reaching this code');
                } catch (Throwable $exception) {
                    $this->assertInstanceOf(IllegalStateException::class, $exception);
                }

                try {
                    $session->advanced()->clusterTransaction()->deleteCompareExchangeValue("usernames/ayende", 0);
                    throw new Exception('It should throw exception before reaching this code');
                } catch (Throwable $exception) {
                    $this->assertInstanceOf(IllegalStateException::class, $exception);
                }

            } finally {
                $session->close();
            }

            $options = new SessionOptions();
            $options->setTransactionMode(TransactionMode::clusterWide());
            $options->setDisableAtomicDocumentWritesInClusterWideTransaction(true);

            $session = $store->openSession($options);
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ayende", $user1);
                $session->advanced()->setTransactionMode(TransactionMode::singleNode());

                try {
                    $session->saveChanges();
                    throw new Exception('It should throw exception before reaching this code');
                } catch (Throwable $exception) {
                    $this->assertInstanceOf(IllegalStateException::class, $exception);
                }

                $session->advanced()->setTransactionMode(TransactionMode::clusterWide());
                $session->saveChanges();

                $u = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, "usernames/ayende");
                $this->assertEquals($user1->getName(), $u->getValue()->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function clusterWideOptions(bool $disableAtomicDocumentWrites = false): SessionOptions
    {
        $sessionOptions = new SessionOptions();
        $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
        if ($disableAtomicDocumentWrites) {
            $sessionOptions->setDisableAtomicDocumentWritesInClusterWideTransaction(true);
        }
        return $sessionOptions;
    }

    public function testTestConcurrentClusterSessions(): void
    {
        $store = $this->getDocumentStore();
        try {
            $user1 = new User();
            $user1->setName("Karmel");

            $user3 = new User();
            $user3->setName("Indych");

            $session1 = $store->openSession(self::clusterWideOptions());
            $session2 = $store->openSession(self::clusterWideOptions());
            try {
                $session1->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ayende", $user1);
                $session1->store($user1, "users/1");

                $session2->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/karmel", $user3);
                $session2->store($user3, "users/3");

                $session1->saveChanges();
                $session2->saveChanges();
            } finally {
                $session1->close();
                $session2->close();
            }

            $session = $store->openSession();
            try {
                $this->assertEquals($user1->getName(), $session->load(User::class, "users/1")->getName());
                $this->assertEquals($user3->getName(), $session->load(User::class, "users/3")->getName());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testTestSessionMixture(): void
    {
        $store = $this->getDocumentStore();
        try {
            $user1 = new User();
            $user1->setName("Karmel");

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ayende", $user1);
                $session->store($user1);
                $session->saveChanges();
                $changeVector = $session->advanced()->getChangeVectorFor($user1);
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->setUseOptimisticConcurrency(true);
                $session->store($user1, $changeVector);
                $session->saveChanges();
                $this->expectNotToPerformAssertions();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testSessionCompareExchangeCommands(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $user1 = new User();
                $user1->setName("Karmel");

                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ayende", $user1);
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/karmel", $user1);
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/grisha", $user1);
                $session->saveChanges();

                $user = $session->advanced()->clusterTransaction()->getCompareExchangeValue(User::class, "usernames/ayende");
                $this->assertEquals($user1->getName(), $user->getValue()->getName());

                $values = $session->advanced()->clusterTransaction()->getCompareExchangeValues(User::class, ["usernames/ayende", "usernames/karmel", "usernames/grisha"]);
                $this->assertCount(3, $values);
                $this->assertEquals($user->getIndex(), $values["usernames/ayende"]->getIndex());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testThrowOnOptimisticConcurrency(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $session->advanced()->setUseOptimisticConcurrency(true);

                $this->expectException(IllegalStateException::class);
                $session->saveChanges();
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanAddNullValueToCompareExchange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $id = "test/user";
                $session->advanced()->clusterTransaction()->createCompareExchangeValue($id, null);
                $session->saveChanges();

                $compareExchangeValue = $session->advanced()->clusterTransaction()->getCompareExchangeValue(null, $id);
                $this->assertNull($compareExchangeValue->getValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanGetListCompareExchange(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $value = ["1", null, "2"];
                $id = "test/user";
                $session->advanced()->clusterTransaction()->createCompareExchangeValue($id, $value);
                $session->saveChanges();

                $compareExchangeValue = $session->advanced()->clusterTransaction()->getCompareExchangeValue(null, $id);
                $this->assertSame($value, $compareExchangeValue->getValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanModifyingAtomicGuardViaOperations(): void
    {
        $store = $this->getDocumentStore();
        try {
            $docId = "users/1";
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $user = new User();
                $user->setName("Grisha");
                $session->store($user, $docId);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $compareExchangeKey = "rvn-atomic/" . $docId;
            $val = $store->operations()->send(new GetCompareExchangeValueOperation(null, $compareExchangeKey));
            $value = $val->getValue();
            $value["Locked"] = true;
            $store->operations()->send(new PutCompareExchangeValueOperation($val->getKey(), $value, $val->getIndex()));

            $val = $store->operations()->send(new GetCompareExchangeValueOperation(null, $compareExchangeKey));
            $this->assertTrue($val->getValue()["Locked"]);
        } finally {
            $store->close();
        }
    }

    public function testLoadAndIncludeClusterWideTransactionCmpxchgWhenCmpxchgIsFromLastClusterTransactionWithNoDatabaseCommandShouldGetCmpxchg(): void
    {
        $store = $this->getDocumentStore();
        try {
            $cmpxchgId = "cmpxchg/0";
            $id = "testObjs/1";

            $session = $store->openSession(self::clusterWideOptions(true));
            try {
                $company = new Company();
                $company->setExternalId($cmpxchgId);
                $session->store($company, $id);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::clusterWideOptions(true));
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue($cmpxchgId, "some-value");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::clusterWideOptions(true));
            try {
                $session->load(Company::class, $id, function ($i) {
                    $i->includeCompareExchangeValue("externalId");
                });
                $numberOfRequests = $session->advanced()->getNumberOfRequests();

                $value = $session->advanced()->clusterTransaction()->getCompareExchangeValue(null, $cmpxchgId);
                $this->assertNotNull($value);
                $this->assertEquals($numberOfRequests, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testQueryIncludeCmpxchgWhenEmptyShouldNotCreateAdditionalRequest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $notExistCmpxchgId = "not-exist";

            $indexDefinition = new IndexDefinition();
            $indexDefinition->setName("TestIndex");
            $indexDefinition->setMaps(["from c in docs.Companies select new { c.externalId }"]);
            $store->maintenance()->send(new PutIndexesOperation($indexDefinition));

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $session->store(new Company());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->waitForIndexing($store);

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $session->advanced()
                    ->rawQuery(Company::class, '
declare function incl(c) {
    includes.cmpxchg($ce);
    return c;
}
from index \'TestIndex\' as c
select incl(c)')
                    ->addParameter("ce", $notExistCmpxchgId)
                    ->toList();

                $numberOfRequests = $session->advanced()->getNumberOfRequests();
                $cmpxchg = $session->advanced()->clusterTransaction()->getCompareExchangeValue(null, $notExistCmpxchgId);
                $this->assertNull($cmpxchg);
                $this->assertEquals($numberOfRequests, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testLoadIncludeCmpxchgWhenGetShouldNotTriggerAdditionalRequest(): void
    {
        $store = $this->getDocumentStore();
        try {
            $docId = "testObjs/0";
            $cmpxchgId = "cmpxchg/0";

            $session = $store->openSession();
            try {
                $company = new Company();
                $company->setExternalId($cmpxchgId);
                $session->store($company, $docId);
                $session->saveChanges();

                $result = $store->operations()->send(new PutCompareExchangeValueOperation($cmpxchgId, "some content", 0));
                $this->assertTrue($result->isSuccessful());
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $session->load(Company::class, $docId, function ($i) {
                    $i->includeCompareExchangeValue("externalId");
                });

                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
                $session->advanced()->clusterTransaction()->getCompareExchangeValue(null, $cmpxchgId);
                $this->assertEquals(1, $session->advanced()->getNumberOfRequests());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
