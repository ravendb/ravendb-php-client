<?php

namespace tests\RavenDB\Test\Issues;

use DateTime;
use RavenDB\Documents\DocumentStore;
use RavenDB\Documents\Operations\TimeSeries\AppendOperation;
use RavenDB\Documents\Operations\TimeSeries\GetTimeSeriesOperation;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesBatchOperation;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesOperation;
use RavenDB\Documents\Operations\TimeSeries\TimeSeriesRangeResult;
use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14651Test extends RemoteTestBase
{
    public function testCanAvoidPassingTagInBatchOperation(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store);
            $timestamp = DateUtils::addSeconds(DateUtils::today(), 1);

            $timeSeriesOp = new TimeSeriesOperation("Heartrate");
            $timeSeriesOp->append(new AppendOperation($timestamp, [59]));
            $store->operations()->send(new TimeSeriesBatchOperation("users/ayende", $timeSeriesOp));

            $this->assertSingleEntry($store, $timestamp, null);
        } finally {
            $store->close();
        }
    }

    public function testCanAvoidPassingTagInSessionAppend(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store);
            $timestamp = DateUtils::addSeconds(DateUtils::today(), 1);

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "Heartrate")->append($timestamp, [59]);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertSingleEntry($store, $timestamp, null);
        } finally {
            $store->close();
        }
    }

    public function testCanUseSingleValueInSessionAppend(): void
    {
        $store = $this->getDocumentStore();
        try {
            $this->storeUser($store);
            $timestamp = DateUtils::addSeconds(DateUtils::today(), 1);

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "Heartrate")->append($timestamp, 59, "watches/fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertSingleEntry($store, $timestamp, "watches/fitbit");
        } finally {
            $store->close();
        }
    }

    private function storeUser(DocumentStore $store): void
    {
        $session = $store->openSession();
        try {
            $session->store(new User(), "users/ayende");
            $session->saveChanges();
        } finally {
            $session->close();
        }
    }

    private function assertSingleEntry(DocumentStore $store, DateTime $timestamp, ?string $tag): void
    {
        /** @var TimeSeriesRangeResult $rangeResult */
        $rangeResult = $store->operations()->send(new GetTimeSeriesOperation("users/ayende", "Heartrate"));

        $this->assertCount(1, $rangeResult->getEntries());
        $value = $rangeResult->getEntries()[0];
        $this->assertEquals(59, $value->getValues()[0]);
        $this->assertEquals($tag, $value->getTag());
        $this->assertEquals($timestamp, $value->getTimestamp());
    }
}
