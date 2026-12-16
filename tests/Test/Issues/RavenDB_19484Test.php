<?php

namespace tests\RavenDB\Test\Issues;

use DateTime;
use DateTimeZone;
use tests\RavenDB\Infrastructure\Entity\User;
use tests\RavenDB\RemoteTestBase;

class RavenDB_19484Test extends RemoteTestBase
{
    public function testIncSeriesTwicePerSession(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $docId = "just-there-for-ref";
                $session->store(new User(), $docId);
                $session->saveChanges();

                $dateTime = new DateTime('2023-08-05 15:46:10', new DateTimeZone('UTC'));
                $session->incrementalTimeSeriesFor($docId, "INC:MySeries")->increment($dateTime, [0, 1]);
                $session->incrementalTimeSeriesFor($docId, "INC:MySeries")->increment($dateTime, [0, 3]);
                $session->saveChanges();

                $entries = $session->incrementalTimeSeriesFor($docId, "INC:MySeries")->get();

                $this->assertCount(1, $entries);
                $this->assertEquals(4, $entries[0]->getValues()[1]);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
