<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14426Test extends RemoteTestBase
{
    public function testCanDeleteAndReInsertTimeSeriesEntry(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/ayende");
                $tsf = $session->timeSeriesFor("users/ayende", "Heartrate");
                $tsf->append(DateUtils::addMinutes($baseline, 1), [58], "fitbit");
                $tsf->append(DateUtils::addMinutes($baseline, 5), [68], "fitbit");
                $tsf->append(DateUtils::addMinutes($baseline, 10), [78], "fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertEntriesCount($store, 3);

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "Heartrate")
                    ->delete(DateUtils::addMinutes($baseline, 2), DateUtils::addMinutes($baseline, 8));
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $this->assertEntriesCount($store, 2);

            $session = $store->openSession();
            try {
                $session->timeSeriesFor("users/ayende", "Heartrate")->append(DateUtils::addMinutes($baseline, 5), [99], "fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $all = $this->assertEntriesCount($store, 3);
            $this->assertEquals([99], $all[1]->getValues());
        } finally {
            $store->close();
        }
    }

    private function assertEntriesCount($store, int $expected): array
    {
        $session = $store->openSession();
        try {
            $all = $session->timeSeriesFor("users/ayende", "Heartrate")->get()->getArrayCopy();
            $this->assertCount($expected, $all);
            return $all;
        } finally {
            $session->close();
        }
    }
}
