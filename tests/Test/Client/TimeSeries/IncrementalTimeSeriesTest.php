<?php

namespace tests\RavenDB\Test\Client\TimeSeries;

use RavenDB\Constants\Headers;
use RavenDB\Constants\PhpClient;
use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Operations\TimeSeries\GetMultipleTimeSeriesOperation;
use RavenDB\Documents\Operations\TimeSeries\GetTimeSeriesOperation;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesDetails;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesRange;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesRangeResult;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class IncrementalTimeSeriesTest extends RemoteTestBase
{
    private const INCREMENTAL_TS_NAME = Headers::INCREMENTAL_TIME_SERIES_PREFIX . "HeartRate";

    public function testIncrementOperationsWithSameTimestampOnDifferentSessionsShouldWork(): void
    {
        $this->assertIncrementsAcrossSessions([100_000], [100_000], [200_000]);
    }

    public function testShouldIncrementValueOnEditIncrementalEntry(): void
    {
        $this->assertIncrementsAcrossSessions([4], [6], [10]);
    }

    public function testShouldIncrementValueOnEditIncrementalEntry2(): void
    {
        $this->assertIncrementsAcrossSessions([1, 1, 1], [0, 0, 9], [1, 1, 10]);
    }

    public function testShouldIncrementValueOnEditIncrementalEntry3(): void
    {
        $this->assertIncrementsAcrossSessions([1], [2, 10, 9], [3, 10, 9]);
    }

    public function testShouldSplitOperationsIfIncrementContainBothPositiveNegativeValues2(): void
    {
        $this->assertIncrementsAcrossSessions([0, 1, -2, 0, 3, -4], [-3], [-3, 1, -2, 0, 3, -4]);
    }

    public function testShouldIncrementValueOnEditIncrementalEntry4(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $this->increment($store, $baseline, [1, 0], true);
            $this->increment($store, DateUtils::addMinutes($baseline, 1), [1, -3, 0, 0]);
            $this->increment($store, $baseline, [0, 0, 0, 0]);

            $session = $store->openSession();
            try {
                $ts = $session->incrementalTimeSeriesFor("users/ayende", self::INCREMENTAL_TS_NAME)->get();

                $this->assertCount(2, $ts);
                $this->assertEquals([1, 0, 0, 0], $ts[0]->getValues());
                $this->assertEquals([1, -3, 0, 0], $ts[1]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldSplitOperationsIfIncrementContainBothPositiveNegativeValues(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $this->increment($store, $baseline, [1, -2, 3], true);

            $session = $store->openSession();
            try {
                $ts = $session->incrementalTimeSeriesFor("users/ayende", self::INCREMENTAL_TS_NAME)->get($baseline);

                $this->assertCount(1, $ts);
                $this->assertEquals([1, -2, 3], $ts[0]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testMultipleOperationsOnIncrementalTimeSeries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/ayende");
                $ts = $session->incrementalTimeSeriesFor("users/ayende", self::INCREMENTAL_TS_NAME);
                for ($i = 0; $i < 10_000; $i++) {
                    $ts->increment(DateUtils::addMinutes($baseline, $i), $i);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $ts = $session->incrementalTimeSeriesFor("users/ayende", self::INCREMENTAL_TS_NAME)->get();
                $this->assertCount(10_000, $ts);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testShouldThrowIfIncrementalTimeSeriesReceiveNameWithoutIncrementalPrefix(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $this->expectException(IllegalArgumentException::class);
                $this->expectExceptionMessage("must start with " . Headers::INCREMENTAL_TIME_SERIES_PREFIX);

                $session->incrementalTimeSeriesFor("users/karmel", "Heartrate");
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testGetIncrementalTimeSeriesFullResults(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/ayende");
                $ts = $session->incrementalTimeSeriesFor("users/ayende", self::INCREMENTAL_TS_NAME);
                for ($i = 0; $i < 10; $i++) {
                    $ts->increment(DateUtils::addMinutes($baseline, $i), 1);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            /** @var TimeSeriesRangeResult $values */
            $values = $store->operations()->send(
                new GetTimeSeriesOperation("users/ayende", self::INCREMENTAL_TS_NAME, null, null, 0, PhpClient::INT_MAX_VALUE, null, true)
            );
            $this->assertEquals(10, $values->getTotalResults());
            foreach ($values->getEntries() as $entry) {
                $this->assertCount(1, $entry->getNodeValues());
            }

            $range = new TimeSeriesRange();
            $range->setName(self::INCREMENTAL_TS_NAME);

            /** @var TimeSeriesDetails $details */
            $details = $store->operations()->send(
                new GetMultipleTimeSeriesOperation("users/ayende", [$range], 0, PhpClient::INT_MAX_VALUE, null, true)
            );
            $values = $details->getValues()[self::INCREMENTAL_TS_NAME][0];
            $this->assertEquals(10, $values->getTotalResults());
            foreach ($values->getEntries() as $entry) {
                $this->assertCount(1, $entry->getNodeValues());
            }
        } finally {
            $store->close();
        }
    }

    private function assertIncrementsAcrossSessions(array $first, array $second, array $expected): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $this->increment($store, $baseline, $first, true);
            $this->increment($store, $baseline, $second);

            $session = $store->openSession();
            try {
                $ts = $session->incrementalTimeSeriesFor("users/ayende", self::INCREMENTAL_TS_NAME)->get($baseline);

                $this->assertCount(1, $ts);
                $this->assertEquals($expected, $ts[0]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    private function increment(DocumentStore $store, \DateTime $timestamp, array $values, bool $storeUser = false): void
    {
        $session = $store->openSession();
        try {
            if ($storeUser) {
                $user = new User();
                $user->setName("Oren");
                $session->store($user, "users/ayende");
            }
            $session->incrementalTimeSeriesFor("users/ayende", self::INCREMENTAL_TS_NAME)->increment($timestamp, $values);
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }
}
