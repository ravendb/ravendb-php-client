<?php

namespace tests\RavenDB\Test\Issues\RavenDB_11703Test;

use RavenDB\Documents\Changes\CounterChange;
use RavenDB\Documents\Changes\DatabaseChangesInterface;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_11703Test extends RemoteTestBase
{
    public function testCanGetNotificationAboutCounterIncrement(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forCountersOfDocument("users/1");
            $observable->subscribe(function (CounterChange $change) use (&$list) {
                $list[] = $change;
            });
            $observable->ensureSubscribedNow();

            $this->storeUser($store);
            $this->incrementCounters($store, "Likes");

            $counterChange = self::take($changes, $list);
            $this->assertNotNull($counterChange);
            $this->assertEquals("users/1", $counterChange->getDocumentId());
            $this->assertTrue($counterChange->getType()->isPut());
            $this->assertEquals("Likes", $counterChange->getName());
            $this->assertEquals(1, $counterChange->getValue());
            $this->assertNotNull($counterChange->getChangeVector());

            $this->incrementCounters($store, "Likes");

            $counterChange = self::take($changes, $list);
            $this->assertNotNull($counterChange);
            $this->assertEquals("users/1", $counterChange->getDocumentId());
            $this->assertTrue($counterChange->getType()->isIncrement());
            $this->assertEquals("Likes", $counterChange->getName());
            $this->assertEquals(2, $counterChange->getValue());
            $this->assertNotNull($counterChange->getChangeVector());
        } finally {
            $store->close();
        }
    }

    public function testCanGetNotificationAboutCounterDelete(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forCountersOfDocument("users/1");
            $observable->subscribe(function (CounterChange $change) use (&$list) {
                $list[] = $change;
            });
            $observable->ensureSubscribedNow();

            $this->storeUser($store);
            $this->incrementCounters($store, "Likes");

            $counterChange = self::take($changes, $list);
            $this->assertNotNull($counterChange);
            $this->assertTrue($counterChange->getType()->isPut());
            $this->assertEquals(1, $counterChange->getValue());

            $session = $store->openSession();
            try {
                $session->countersFor("users/1")->delete("Likes");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $counterChange = self::take($changes, $list);
            $this->assertNotNull($counterChange);
            $this->assertEquals("users/1", $counterChange->getDocumentId());
            $this->assertTrue($counterChange->getType()->isDelete());
            $this->assertEquals("Likes", $counterChange->getName());
            $this->assertEquals(0, $counterChange->getValue());
            $this->assertNotNull($counterChange->getChangeVector());
        } finally {
            $store->close();
        }
    }

    public function testCanSubscribeToCounterChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store);

            $list = [];
            $collect = function (CounterChange $change) use (&$list) {
                $list[] = $change;
            };

            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forAllCounters();
            $subscription = $observable->subscribe($collect);
            $observable->ensureSubscribedNow();
            $this->incrementCounters($store, "Likes");
            $this->assertNotNull(self::take($changes, $list));
            $subscription->close();

            $observable = $changes->forCounter("Likes");
            $subscription = $observable->subscribe($collect);
            $observable->ensureSubscribedNow();
            $this->incrementCounters($store, "Likes", "Dislikes");
            $this->assertEquals("Likes", self::take($changes, $list)?->getName());
            $subscription->close();

            $this->assertNull(self::take($changes, $list, 1));

            $observable = $changes->forCounterOfDocument("users/1", "Likes");
            $subscription = $observable->subscribe($collect);
            $observable->ensureSubscribedNow();
            $this->incrementCounters($store, "Likes", "Dislikes");
            $this->assertEquals("Likes", self::take($changes, $list)?->getName());
            $subscription->close();

            $this->assertNull(self::take($changes, $list, 1));

            $observable = $changes->forCountersOfDocument("users/1");
            $subscription = $observable->subscribe($collect);
            $observable->ensureSubscribedNow();
            $this->incrementCounters($store, "Likes", "Dislikes");
            $this->assertContains(self::take($changes, $list)?->getName(), ["Likes", "Dislikes"]);
            $this->assertContains(self::take($changes, $list)?->getName(), ["Likes", "Dislikes"]);
            $subscription->close();
        } finally {
            $store->close();
        }
    }

    private function storeUser(DocumentStoreInterface $store): void
    {
        $session = $store->openSession();
        try {
            $session->store(new User(), "users/1");
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function incrementCounters(DocumentStoreInterface $store, string ...$counters): void
    {
        $session = $store->openSession();
        try {
            foreach ($counters as $counter) {
                $session->countersFor("users/1")->increment($counter);
            }
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private static function take(DatabaseChangesInterface $changes, array &$list, int $seconds = 5): ?CounterChange
    {
        $changes->processChanges(Duration::ofSeconds($seconds), function () use (&$list) {
            return count($list) > 0;
        });

        return array_shift($list);
    }
}
