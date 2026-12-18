<?php

namespace tests\RavenDB\Test\Issues\RavenDB_14230Test;

use DateInterval;
use DateTime;
use DateTimeInterface;
use DateTimeZone;
use RavenDB\Documents\Changes\DatabaseChangesInterface;
use RavenDB\Documents\Changes\TimeSeriesChange;
use RavenDB\Documents\DocumentStoreInterface;
use RavenDB\Type\Duration;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14230Test extends RemoteTestBase
{
    public function testCanGetNotificationAboutTimeSeriesAppend(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forTimeSeriesOfDocument("users/1");
            $observable->subscribe(function (TimeSeriesChange $change) use (&$list) {
                $list[] = $change;
            });
            $observable->ensureSubscribedNow();

            $this->storeUser($store);

            $date = self::nowWithMilliseconds();
            $this->append($store, "Likes", $date, 33);

            $timeSeriesChange = self::take($changes, $list);
            $this->assertNotNull($timeSeriesChange);
            $this->assertEquals("users/1", $timeSeriesChange->getDocumentId());
            $this->assertTrue($timeSeriesChange->getType()->isPut());
            $this->assertEquals("Likes", $timeSeriesChange->getName());
            $this->assertSameInstant($date, $timeSeriesChange->getFrom());
            $this->assertSameInstant($date, $timeSeriesChange->getTo());
            $this->assertNotNull($timeSeriesChange->getChangeVector());

            $date = self::nowWithMilliseconds()->add(new DateInterval("PT1S"));
            $this->append($store, "Likes", $date, 22);

            $timeSeriesChange = self::take($changes, $list);
            $this->assertNotNull($timeSeriesChange);
            $this->assertTrue($timeSeriesChange->getType()->isPut());
            $this->assertSameInstant($date, $timeSeriesChange->getFrom());
            $this->assertSameInstant($date, $timeSeriesChange->getTo());
        } finally {
            $store->close();
        }
    }

    public function testCanGetNotificationAboutTimeSeriesDelete(): void
    {
        $store = $this->getDocumentStore();
        try {
            $list = [];
            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forTimeSeriesOfDocument("users/1");
            $observable->subscribe(function (TimeSeriesChange $change) use (&$list) {
                $list[] = $change;
            });
            $observable->ensureSubscribedNow();

            $this->storeUser($store);

            $date = self::nowWithMilliseconds();
            $dateAndMinute = (clone $date)->add(new DateInterval("PT1M"));

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/1", "Likes")->append($date, 33);
                $session->timeSeriesFor("users/1", "Likes")->append($dateAndMinute, 22);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $timeSeriesChange = self::take($changes, $list);
            $this->assertNotNull($timeSeriesChange);
            $this->assertTrue($timeSeriesChange->getType()->isPut());
            $this->assertSameInstant($date, $timeSeriesChange->getFrom());
            $this->assertSameInstant($dateAndMinute, $timeSeriesChange->getTo());

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/1", "Likes")->delete($date, $date);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $timeSeriesChange = self::take($changes, $list);
            $this->assertNotNull($timeSeriesChange);
            $this->assertEquals("users/1", $timeSeriesChange->getDocumentId());
            $this->assertTrue($timeSeriesChange->getType()->isDelete());
            $this->assertEquals("Likes", $timeSeriesChange->getName());
            $this->assertNotNull($timeSeriesChange->getChangeVector());
            $this->assertSameInstant($date, $timeSeriesChange->getFrom());
            $this->assertSameInstant($date, $timeSeriesChange->getTo());

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/1", "Likes")->delete();
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $timeSeriesChange = self::take($changes, $list);
            $this->assertNotNull($timeSeriesChange);
            $this->assertTrue($timeSeriesChange->getType()->isDelete());
            $this->assertEquals("Likes", $timeSeriesChange->getName());
            $this->assertNull($timeSeriesChange->getFrom());
            $this->assertNull($timeSeriesChange->getTo());
        } finally {
            $store->close();
        }
    }

    public function testCanSubscribeToTimeSeriesChanges(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store);

            $list = [];
            $collect = function (TimeSeriesChange $change) use (&$list) {
                $list[] = $change;
            };

            $changes = $store->changes();
            $changes->ensureConnectedNow();

            $observable = $changes->forAllTimeSeries();
            $subscription = $observable->subscribe($collect);
            $observable->ensureSubscribedNow();
            $this->append($store, "Likes", new DateTime(), 1);
            $timeSeriesChange = self::take($changes, $list);
            $subscription->close();
            $this->assertNotNull($timeSeriesChange?->getCollectionName());

            $observable = $changes->forTimeSeries("Likes");
            $subscription = $observable->subscribe($collect);
            $observable->ensureSubscribedNow();
            $this->appendLikesAndDislikes($store, 2, 3);
            $this->assertEquals("Likes", self::take($changes, $list)?->getName());
            $subscription->close();

            $this->assertNull(self::take($changes, $list, 1));

            $observable = $changes->forTimeSeriesOfDocument("users/1", "Likes");
            $subscription = $observable->subscribe($collect);
            $observable->ensureSubscribedNow();
            $this->appendLikesAndDislikes($store, 4, 5);
            $this->assertEquals("Likes", self::take($changes, $list)?->getName());
            $subscription->close();

            $this->assertNull(self::take($changes, $list, 1));

            $observable = $changes->forTimeSeriesOfDocument("users/1");
            $subscription = $observable->subscribe($collect);
            $observable->ensureSubscribedNow();
            $this->appendLikesAndDislikes($store, 6, 7);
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

    private function append(DocumentStoreInterface $store, string $name, DateTime $date, float $value): void
    {
        $session = $store->openSession();
        try {
            $session->timeSeriesFor("users/1", $name)->append($date, $value);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function appendLikesAndDislikes(DocumentStoreInterface $store, float $likes, float $dislikes): void
    {
        $session = $store->openSession();
        try {
            $session->timeSeriesFor("users/1", "Likes")->append(new DateTime(), $likes);
            $session->timeSeriesFor("users/1", "Dislikes")->append(new DateTime(), $dislikes);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function assertSameInstant(DateTimeInterface $expected, ?DateTimeInterface $actual): void
    {
        $this->assertNotNull($actual);
        $this->assertEquals(
            $expected->format("Y-m-d\TH:i:s.vP"),
            DateTime::createFromInterface($actual)->setTimezone($expected->getTimezone())->format("Y-m-d\TH:i:s.vP")
        );
    }

    private static function nowWithMilliseconds(): DateTime
    {
        return DateTime::createFromFormat("U.v", sprintf("%.3F", microtime(true)), new DateTimeZone("UTC"));
    }

    private static function take(DatabaseChangesInterface $changes, array &$list, int $seconds = 5): ?TimeSeriesChange
    {
        $changes->processChanges(Duration::ofSeconds($seconds), function () use (&$list) {
            return count($list) > 0;
        });

        return array_shift($list);
    }
}
