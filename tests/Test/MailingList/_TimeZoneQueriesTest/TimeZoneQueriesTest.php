<?php

namespace tests\RavenDB\Test\MailingList\_TimeZoneQueriesTest;

use DateTimeImmutable;
use DateTimeZone;
use tests\RavenDB\RemoteTestBase;

class TimeZoneQueriesTest extends RemoteTestBase
{
    public function testCanQueryAtSpecificTimeZone(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $item = new Item();
                $item->setAt(new DateTimeImmutable("2011-11-11 11:00:00", new DateTimeZone("+03:00")));
                $session->store($item);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $this->assertCount(1, $session->query(Item::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("at", new DateTimeImmutable("2011-11-11 13:00:00", new DateTimeZone("+05:00")))
                    ->toList());

                $this->assertCount(1, $session->query(Item::class)
                    ->whereGreaterThan("at", new DateTimeImmutable("2011-11-11 10:00:00", new DateTimeZone("+03:00")))
                    ->toList());

                $this->assertCount(1, $session->query(Item::class)
                    ->whereLessThan("at", new DateTimeImmutable("2011-11-11 10:00:00", new DateTimeZone("-06:00")))
                    ->toList());
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
