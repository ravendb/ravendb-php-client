<?php

namespace tests\RavenDB\Test\Issues\RavenDB_13488Test;

use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Documents\Session\TransactionMode;
use RavenDB\Exceptions\ConcurrencyException;
use RavenDB\Exceptions\IllegalStateException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;
use Throwable;

class RavenDB_13488Test extends RemoteTestBase
{
    public function testClearShouldClearDefferedCommandsAsWell(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $firstUser = new User();
                $firstUser->setName("UserWithoutAttachment");
                $session->store($firstUser, "users/1");
                $session->saveChanges();
                $firstCV = $session->advanced()->getChangeVectorFor($firstUser);
                $firstUser->setLastName("Changed");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $session->advanced()->setUseOptimisticConcurrency(true);
                $concurrentUser = new User();
                $concurrentUser->setName("UserWithAttachment");
                $session->store($concurrentUser, "users/1", $firstCV);
                $session->advanced()->attachments()->store($concurrentUser, "myPic", implode(array_map("chr", [1, 2, 3, 4])));

                try {
                    $session->saveChanges();
                    $this->fail("Expected ConcurrencyException");
                } catch (Throwable $exception) {
                    $this->assertInstanceOf(ConcurrencyException::class, $exception);
                }
                $this->assertEquals(1, $session->getDeferredCommandsCount());

                $session->advanced()->clear();
                $this->assertEquals(0, $session->getDeferredCommandsCount());

                $session->store($concurrentUser, "users/1");
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testClearShouldClearClusterOperationsAsWell(): void
    {
        $store = $this->getDocumentStore();
        try {
            $sessionOptions = new SessionOptions();
            $sessionOptions->setTransactionMode(TransactionMode::clusterWide());
            $session = $store->openSession($sessionOptions);
            try {
                $clusterTransaction = $session->advanced()->clusterTransaction();
                $clusterTransaction->createCompareExchangeValue("foo", "bar");
                $clusterTransaction->deleteCompareExchangeValue("foo2", 2);

                foreach (["foo" => "bar", "foo2" => 2] as $key => $value) {
                    try {
                        $clusterTransaction->createCompareExchangeValue($key, $value);
                        $this->fail("Expected IllegalStateException");
                    } catch (Throwable $exception) {
                        $this->assertInstanceOf(IllegalStateException::class, $exception);
                    }
                }

                $session->advanced()->clear();
                $clusterTransaction->createCompareExchangeValue("foo", "bar");
                $clusterTransaction->createCompareExchangeValue("foo2", 2);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
