<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Session\TransactionMode;
use RavenDB\Exceptions\ClusterTransactionConcurrencyException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_17128Test extends RemoteTestBase
{
    private static function clusterWideOptions(): SessionOptions
    {
        $sessionOptions = new SessionOptions();
        $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
        return $sessionOptions;
    }

    public function testConcurrencyExceptionShouldIncludeConflictsInfoCompareExchangeClusterWide(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ravendb", new User());
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("emails/info@ravendb.net", new User());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::clusterWideOptions());
            try {
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("usernames/ravendb", new User());
                $session->advanced()->clusterTransaction()->createCompareExchangeValue("emails/info@ravendb.net", new User());

                try {
                    $session->saveChanges();
                    $this->fail("ClusterTransactionConcurrencyException expected");
                } catch (ClusterTransactionConcurrencyException $ex) {
                    $violations = $ex->getConcurrencyViolations();
                    $this->assertCount(2, $violations);

                    $this->assertTrue($violations[0]->getType()->isCompareExchange());
                    $this->assertEquals("usernames/ravendb", $violations[0]->getId());
                    $this->assertEquals(0, $violations[0]->getExpected());
                    $this->assertGreaterThan(0, $violations[0]->getActual());

                    $this->assertTrue($violations[1]->getType()->isCompareExchange());
                    $this->assertEquals("emails/info@ravendb.net", $violations[1]->getId());
                    $this->assertEquals(0, $violations[1]->getExpected());
                    $this->assertGreaterThan(0, $violations[1]->getActual());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testConcurrencyExceptionShouldIncludeConflictsInfoDocumentsClusterWide(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::clusterWideOptions());
            try {
                $user1 = new User();
                $user1->setAge(1);
                $session->store($user1, "objects/1");

                $user2 = new User();
                $user2->setAge(2);
                $session->store($user2, "objects/2");

                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::clusterWideOptions());
            $session2 = $store->openSession(self::clusterWideOptions());
            try {
                $o1 = $session->load(User::class, "objects/1");
                $o2 = $session->load(User::class, "objects/2");

                $o12 = $session2->load(User::class, "objects/1");
                $o22 = $session2->load(User::class, "objects/2");

                $o12->setAge(12);
                $o22->setAge(22);

                $session2->saveChanges();

                $o1->setAge(13);
                $o2->setAge(23);

                try {
                    $session->saveChanges();
                    $this->fail("ClusterTransactionConcurrencyException expected");
                } catch (ClusterTransactionConcurrencyException $ex) {
                    $violations = $ex->getConcurrencyViolations();
                    $this->assertCount(2, $violations);

                    $this->assertTrue($violations[0]->getType()->isDocument());
                    $this->assertEquals("rvn-atomic/objects/1", $violations[0]->getId());
                    $this->assertGreaterThan(0, $violations[0]->getExpected());
                    $this->assertGreaterThan(0, $violations[0]->getActual());

                    $this->assertTrue($violations[1]->getType()->isDocument());
                    $this->assertEquals("rvn-atomic/objects/2", $violations[1]->getId());
                    $this->assertGreaterThan(0, $violations[1]->getExpected());
                    $this->assertGreaterThan(0, $violations[1]->getActual());
                }
            } finally {
                $session->close();
                $session2->close();
            }
        } finally {
            $store->close();
        }
    }
}
