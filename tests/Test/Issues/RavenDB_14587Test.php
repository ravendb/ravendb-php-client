<?php

namespace tests\RavenDB\Test\Issues;

use RavenDB\Utils\DateUtils;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_14587Test extends RemoteTestBase
{
    public function testCanAppendDifferentNumberOfValues(): void
    {
        $store = $this->getDocumentStore();
        try {
            $baseline = DateUtils::today();

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $tsf = $session->timeSeriesFor("users/1", "heartrate");
                for ($i = 0; $i < 100; $i++) {
                    $tsf->append(DateUtils::addDays($baseline, $i), [1, 2, 3]);
                }
                for ($i = 100; $i < 200; $i++) {
                    $tsf->append(DateUtils::addDays($baseline, $i), [1, 2]);
                }
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $entries = $session->timeSeriesFor("users/1", "heartrate")->get();
                $this->assertCount(200, $entries);
                $this->assertEquals([1, 2, 3], $entries[99]->getValues());
                $this->assertEquals([1, 2], $entries[100]->getValues());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
