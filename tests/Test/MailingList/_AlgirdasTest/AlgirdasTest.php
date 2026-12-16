<?php

namespace tests\RavenDB\Test\MailingList\_AlgirdasTest;

use DateTimeImmutable;
use DateTimeZone;
use tests\RavenDB\RemoteTestBase;

class AlgirdasTest extends RemoteTestBase
{
    public function testCheckForCorrectDateCompareBetweenLocalAndUtc(): void
    {
        $store = $this->getDocumentStore();
        try {
            $localDate = new DateTimeImmutable("now", new DateTimeZone("+02:00"));

            $obj = new ObjectWithDate();
            $obj->setLocalDate($localDate);
            $obj->setUtcDate($localDate->setTimezone(new DateTimeZone("UTC")));

            $session = $store->openSession();
            try {
                $session->store($obj);
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $readSession = $store->openSession();
            try {
                $results = $readSession->query(ObjectWithDate::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("localDate", $obj->getUtcDate())
                    ->toList();

                $this->assertCount(1, $results);
                $this->assertEquals($obj->getId(), $results[0]->getId());
            } finally {
                $readSession->close();
            }
        } finally {
            $store->close();
        }
    }
}
