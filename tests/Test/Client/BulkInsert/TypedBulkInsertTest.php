<?php

namespace tests\RavenDB\Test\Client\BulkInsert;

use DateTime;
use RavenDB\Documents\Session\TimeSeries\TypedTimeSeriesEntry;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;
use tests\RavenDB\Test\Client\TimeSeries\_TimeSeriesTypedSessionTest\HeartRateMeasure;

class TypedBulkInsertTest extends RemoteTestBase
{
    public function testCanCreateSimpleTimeSeries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $bulkInsert = $store->bulkInsert();
            $bulkInsert->store(new User(), "users/ayende");
            $timeSeries = $bulkInsert->typedTimeSeriesFor(HeartRateMeasure::class, "users/ayende", "HeartRateMeasures");
            $timeSeries->append(DateUtils::addMinutes($baseLine, 1), HeartRateMeasure::create(59), "watches/fitbit");

            $entry = new TypedTimeSeriesEntry();
            $entry->setTimestamp(DateUtils::addMinutes($baseLine, 2));
            $entry->setValue(HeartRateMeasure::create(60));
            $timeSeries->append($entry);
            $timeSeries->close();
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $values = $session->typedTimeSeriesFor(HeartRateMeasure::class, "users/ayende")->get();
                $this->assertCount(2, $values);
                $this->assertEquals(59, $values[0]->getValue()->getHeartRate());
                $this->assertEquals("watches/fitbit", $values[0]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $values[0]->getTimestamp());
                $this->assertEquals(60, $values[1]->getValue()->getHeartRate());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanCreateTimeSeriesWithoutPassingName(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $bulkInsert = $store->bulkInsert();
            $bulkInsert->store(new User(), "users/ayende");
            $timeSeries = $bulkInsert->typedTimeSeriesFor(HeartRateMeasure::class, "users/ayende");
            $timeSeries->append(DateUtils::addMinutes($baseLine, 1), HeartRateMeasure::create(59), "watches/fitbit");
            $timeSeries->close();
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $names = $session->advanced()->getTimeSeriesFor($session->load(User::class, "users/ayende"));
                $this->assertEquals(["HeartRateMeasures"], $names);
                $value = $session->typedTimeSeriesFor(HeartRateMeasure::class, "users/ayende")->get()[0];
                $this->assertEquals(59, $value->getValue()->getHeartRate());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
