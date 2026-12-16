<?php

namespace tests\RavenDB\Test\Client\BulkInsert;

use RavenDB\Exceptions\IllegalArgumentException;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class BulkInsertCountersTest extends RemoteTestBase
{
    public function testIncrementCounter(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $user1 = new User();
            $user1->setName("Aviv1");
            $bulkInsert->store($user1, "users/1");
            $user2 = new User();
            $user2->setName("Aviv2");
            $bulkInsert->store($user2, "users/2");

            $counter = $bulkInsert->countersFor("users/1");
            $counter->increment("likes", 100);
            $counter->increment("downloads", 500);
            $bulkInsert->countersFor("users/2")->increment("votes", 1000);
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $this->assertEquals(100, $session->countersFor("users/1")->get("likes"));
                $this->assertEquals(500, $session->countersFor("users/1")->get("downloads"));
                $this->assertEquals(1000, $session->countersFor("users/2")->get("votes"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testAddDocumentAfterIncrementCounter(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $user = new User();
            $user->setName("Grisha");
            $bulkInsert->store($user, "users/1");
            $bulkInsert->countersFor("users/1")->increment("likes", 100);
            $user2 = new User();
            $user2->setName("Kotler");
            $bulkInsert->store($user2, "users/2");
            $bulkInsert->countersFor("users/2")->increment("votes", 1000);
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $this->assertEquals("Kotler", $session->load(User::class, "users/2")->getName());
                $this->assertEquals(100, $session->countersFor("users/1")->get("likes"));
                $this->assertEquals(1000, $session->countersFor("users/2")->get("votes"));
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testIncrementManyCounters(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $bulkInsert->store(new User(), "users/1");
            $counters = $bulkInsert->countersFor("users/1");
            for ($i = 1; $i < 2000; $i++) {
                $counters->increment("counter" . $i, $i);
            }
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $all = $session->countersFor("users/1")->getAll();
                $this->assertCount(1999, $all);
                $this->assertEquals(1999, $all["counter1999"]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testIncrementCounterNullId(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $this->expectException(IllegalArgumentException::class);
            $this->expectExceptionMessage("Document id cannot be null or empty");
            $bulkInsert->countersFor(null);
        } finally {
            $store->close();
        }
    }
}
