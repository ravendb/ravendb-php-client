<?php

namespace tests\RavenDB\Test\Bugs\_QueryingDateTimeTest;

use DateInterval;
use DateTimeImmutable;
use tests\RavenDB\RemoteTestBase;

class QueryingDateTimeTest extends RemoteTestBase
{
    public function testQueryingNonUtcTime(): void
    {
        $store = $this->getDocumentStore();
        try {
            $dateTime1 = new DateTimeImmutable("2011-04-08T22:00:00.0000000+02:00");
            $dateTime2 = $dateTime1->sub(new DateInterval("PT2H"));

            $session = $store->openSession();
            try {
                $foo = new Foo();
                $foo->setUtcTime($dateTime1);
                $session->store($foo);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertEquals(1, $session->query(Foo::class)->whereGreaterThanOrEqual("utcTime", $dateTime2)->count());
                $this->assertEquals(1, $session->query(Foo::class)->whereGreaterThanOrEqual("utcTime", $dateTime1)->count());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
