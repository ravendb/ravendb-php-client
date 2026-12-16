<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14312Test extends RemoteTestBase
{
    public function testCanHaveNullTag(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/ayende");
                $session->timeSeriesFor("users/ayende", "Heartrate")->append($baseline, [59]);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $vals = $session->timeSeriesFor("users/ayende", "Heartrate")->get();

                $this->assertCount(1, $vals);
                $this->assertNull($vals[0]->getTag());
                $this->assertEquals($baseline, $vals[0]->getTimestamp());
                $this->assertEquals([59], $vals[0]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }

    public function testCanHaveNullTag2(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();
            $nextMonth = DateUtils::addMonths($baseline, 1);
            $inThreeMonths = DateUtils::addMonths($baseline, 3);

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $tsf = $session->timeSeriesFor("users/1", "HeartRate");
                $tsf->append(DateUtils::addMinutes($baseline, 61), [59], "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($baseline, 62), [79], "watches/apple");
                $tsf->append(DateUtils::addMinutes($baseline, 63), [69]);
                $tsf->append(DateUtils::addMinutes($nextMonth, 61), [159], "watches/apple");
                $tsf->append(DateUtils::addMinutes($nextMonth, 62), [179]);
                $tsf->append(DateUtils::addMinutes($nextMonth, 63), [169], "watches/fitbit");
                $tsf->append(DateUtils::addMinutes($inThreeMonths, 61), [159]);
                $tsf->append(DateUtils::addMinutes($inThreeMonths, 62), [179]);
                $tsf->append(DateUtils::addMinutes($inThreeMonths, 63), [169], "watches/fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertCount(9, $session->timeSeriesFor("users/1", "HeartRate")->get());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
