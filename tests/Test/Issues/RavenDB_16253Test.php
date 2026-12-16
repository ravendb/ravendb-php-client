<?php

namespace tests\RavenDB\Test\Issues;

use DateTime;
use DateTimeZone;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_16253Test extends RemoteTestBase
{
    public function testCanAppendMinValueTimestamp(): void
    {
        $store = $this->getDocumentStore();
        try {
            $minValue = new DateTime('0001-01-01 00:00:00', new DateTimeZone('UTC'));

            $session = $store->openSession();
            try {
                $session->store(new User(), "users/1");
                $session->timeSeriesFor("users/1", "HeartRate")->append($minValue, 0, "watches/fitbit");
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $entries = $session->timeSeriesFor("users/1", "HeartRate")->get();
                $this->assertCount(1, $entries);
                $this->assertEquals($minValue, $entries[0]->getTimestamp());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
