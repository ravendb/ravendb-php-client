<?php

namespace tests\RavenDB\Test\Client\TimeSeries;

use DateTime;
use DateTimeInterface;
use RavenDB\Documents\Operations\TimeSeries\AppendOperation;
use RavenDB\Documents\Operations\TimeSeries\DeleteOperation;
use RavenDB\Documents\Operations\TimeSeries\GetTimeSeriesOperation;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesBatchOperation;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesOperation;
use RavenDB\Documents\Session\SessionOptions;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class TimeSeriesStatsUpdateTest extends RemoteTestBase
{
    public function testRavenDB_14877(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1-A");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $now = new DateTime();
            $append = new TimeSeriesOperation("test");
            $append->append(new AppendOperation(self::oldTime(), [798], "as"));
            $append->append(new AppendOperation($now, [78], "as"));
            $append->append(new AppendOperation($now, [73], "as"));
            $store->operations()->send(new TimeSeriesBatchOperation("users/1-A", $append));

            $deleteRecent = new TimeSeriesOperation("test");
            $deleteRecent->delete(new DeleteOperation(DateUtils::addDays($now, -2), DateUtils::addDays($now, 2)));
            $store->operations()->send(new TimeSeriesBatchOperation("users/1-A", $deleteRecent));

            $deleteAll = new TimeSeriesOperation("test");
            $deleteAll->delete(new DeleteOperation());
            $store->operations()->send(new TimeSeriesBatchOperation("users/1-A", $deleteAll));

            $this->assertNull($store->operations()->send(new GetTimeSeriesOperation("users/1-A", "test")));
        } finally {
            $store->close();
        }
    }

    public function testUpdateStatsAfterEndDeletion(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::noCaching());
            try {
                $user = new User();
                $session->store($user, "users/1-A");
                $ts = $session->timeSeriesFor($user, "HR");

                $now = new DateTime();
                $ts->append($now, 73);
                $ts->append(self::oldTime(), 1);
                $session->saveChanges();

                $ts->delete(DateUtils::addDays($now, -2), DateUtils::addDays($now, 2));
                $session->saveChanges();

                $after1delete = $ts->get();
                $this->assertCount(1, $after1delete);
                $this->assertSameMilliseconds(self::oldTime(), $after1delete[0]->getTimestamp());

                $ts->delete();
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::noCaching());
            try {
                $this->assertNull($session->timeSeriesFor("users/1-A", "HR")->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testUpdateStatsAfterStartDeletion(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::noCaching());
            try {
                $user = new User();
                $session->store($user, "users/1-A");
                $ts = $session->timeSeriesFor($user, "HR");

                $now = new DateTime();
                $ts->append($now, 73);
                $ts->append(self::oldTime(), 1);
                $session->saveChanges();

                $ts->deleteAt(self::oldTime());
                $session->saveChanges();

                $after1delete = $ts->get();
                $this->assertCount(1, $after1delete);
                $this->assertSameMilliseconds($now, $after1delete[0]->getTimestamp());

                $ts->delete();
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession(self::noCaching());
            try {
                $this->assertNull($session->timeSeriesFor("users/1-A", "HR")->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testUpdateStatsAfterEndReplacement(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::noCaching());
            try {
                $user = new User();
                $session->store($user, "users/1-A");
                $ts = $session->timeSeriesFor($user, "HR");

                $now = new DateTime();
                $ts->append($now, 73);
                $ts->append(self::oldTime(), 1);
                $session->saveChanges();

                $ts->deleteAt($now);
                $now = DateUtils::addSeconds(new DateTime(), 1);
                $ts->append($now, 76);
                $session->saveChanges();

                $values = $ts->get();
                $this->assertCount(2, $values);
                $this->assertSameMilliseconds($now, $values[1]->getTimestamp());
                $this->assertEquals(76, $values[1]->getValue());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testUpdateStatsAfterStartReplacement(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession(self::noCaching());
            try {
                $user = new User();
                $session->store($user, "users/1-A");
                $ts = $session->timeSeriesFor($user, "HR");

                $ts->append(new DateTime(), 73);
                $ts->append(self::oldTime(), 1);
                $session->saveChanges();

                $first = DateUtils::addMinutes(self::oldTime(), -1);
                $ts->append($first, 76);
                $session->saveChanges();

                $values = $ts->get();
                $this->assertCount(3, $values);
                $this->assertSameMilliseconds($first, $values[0]->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private static function oldTime(): DateTime
    {
        return new DateTime('2019-04-23 00:05:00');
    }

    private static function noCaching(): SessionOptions
    {
        $options = new SessionOptions();
        $options->setNoCaching(true);
        return $options;
    }

    private function assertSameMilliseconds(DateTimeInterface $expected, DateTimeInterface $actual): void
    {
        $this->assertEquals($expected->format('U.v'), $actual->format('U.v'));
    }
}
