<?php

namespace tests\RavenDB\Test\Client\BulkInsert;

use DateTime;
use RavenDB\Exceptions\Documents\BulkInsert\BulkInsertInvalidOperationException;
use RavenDB\Exceptions\IllegalArgumentException;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class TimeSeriesBulkInsertTest extends RemoteTestBase
{
    public function testCanCreateSimpleTimeSeries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $bulkInsert = $store->bulkInsert();
            $user = new User();
            $user->setName("Oren");
            $bulkInsert->store($user, "users/ayende");

            $timeSeries = $bulkInsert->timeSeriesFor("users/ayende", "Heartrate");
            $timeSeries->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");
            $timeSeries->append(DateUtils::addMinutes($baseLine, 2), [60, 61]);
            $timeSeries->close();
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $values = $session->timeSeriesFor("users/ayende", "Heartrate")->get();
                $this->assertCount(2, $values);
                $this->assertEquals([59], $values[0]->getValues());
                $this->assertEquals("watches/fitbit", $values[0]->getTag());
                $this->assertEquals(DateUtils::addMinutes($baseLine, 1), $values[0]->getTimestamp());
                $this->assertEquals([60, 61], $values[1]->getValues());
                $this->assertNull($values[1]->getTag());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanStoreLargeNumberOfValues(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $bulkInsert = $store->bulkInsert();
            $bulkInsert->store(new User(), "users/ayende");
            $timeSeries = $bulkInsert->timeSeriesFor("users/ayende", "Heartrate");
            for ($i = 0; $i < 3000; $i++) {
                $timeSeries->append(DateUtils::addSeconds($baseLine, $i), $i, "watches/fitbit");
            }
            $timeSeries->close();
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $values = $session->timeSeriesFor("users/ayende", "Heartrate")->get(start: 0, pageSize: 5000);
                $this->assertCount(3000, $values);
                $this->assertEquals([2999], $values[2999]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testErrorHandling(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());
            $errorMessage = "There is an already running time series operation, did you forget to close it?";

            $bulkInsert = $store->bulkInsert();
            $bulkInsert->store(new User(), "users/ayende");
            $timeSeries = $bulkInsert->timeSeriesFor("users/ayende", "Heartrate");
            $timeSeries->append(DateUtils::addMinutes($baseLine, 1), 59, "watches/fitbit");

            $actions = [
                fn() => $bulkInsert->store(new User()),
                fn() => $bulkInsert->countersFor("test")->increment("1", 1),
                fn() => $bulkInsert->timeSeriesFor("users/ayende", "Pulse"),
                fn() => $bulkInsert->timeSeriesFor("users/ayende", "Heartrate"),
            ];
            foreach ($actions as $action) {
                try {
                    $action();
                    $this->fail("Should have thrown");
                } catch (BulkInsertInvalidOperationException $e) {
                    $this->assertStringContainsString($errorMessage, $e->getMessage());
                }
            }

            $timeSeries->close();
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                $values = $session->timeSeriesFor("users/ayende", "Heartrate")->get();
                $this->assertCount(1, $values);
                $this->assertEquals([59], $values[0]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanHaveBulkInsertWithDocumentsAndAttachmentAndCountersAndTimeSeries(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseLine = DateUtils::truncateDayOfMonth(new DateTime());

            $bulkInsert = $store->bulkInsert();
            for ($i = 0; $i < 10; $i++) {
                $id = "users/" . $i;
                $bulkInsert->store(new User(), $id);
                $bulkInsert->attachmentsFor($id)->store("photo", "image" . $i);
                $bulkInsert->countersFor($id)->increment("likes", $i);
                $timeSeries = $bulkInsert->timeSeriesFor($id, "Heartrate");
                $timeSeries->append(DateUtils::addMinutes($baseLine, 1), $i);
                $timeSeries->close();
            }
            $bulkInsert->close();

            $session = $store->openSession();
            try {
                for ($i = 0; $i < 10; $i++) {
                    $id = "users/" . $i;
                    $this->assertEquals("image" . $i, $session->advanced()->attachments()->get($id, "photo")->getData());
                    $this->assertEquals($i, $session->countersFor($id)->get("likes"));
                    $this->assertEquals([$i], $session->timeSeriesFor($id, "Heartrate")->get()[0]->getValues());
                }
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCreateTimeSeriesWithInvalidNameShouldThrow(): void
    {
        $store = $this->getDocumentStore();
        try {
            $bulkInsert = $store->bulkInsert();
            $this->expectException(IllegalArgumentException::class);
            $this->expectExceptionMessage("Time Series name cannot start with INC: prefix");
            $bulkInsert->timeSeriesFor("users/1", "INC:Heartrate");
        } finally {
            $store->close();
        }
    }
}
