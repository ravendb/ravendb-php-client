<?php

namespace tests\RavenDB\Test\MailingList\_QueryingUsingOrTest;

use DateTime;
use tests\RavenDB\RemoteTestBase;

class QueryingUsingOrTest extends RemoteTestBase
{
    public function testShouldWork(): void
    {
        $store = $this->getDocumentStore();
        try {
            $session = $store->openSession();
            try {
                $session->store(new Foo());
                $session->store(new Foo());
                $session->saveChanges();
            } finally {
                $session->close();
            }

            $session = $store->openSession();
            try {
                $bar = $session->query(Foo::class)
                    ->waitForNonStaleResults()
                    ->whereEquals("expirationTime", null)
                    ->orElse()
                    ->whereGreaterThan("expirationTime", new DateTime())
                    ->toList();

                $this->assertCount(2, $bar);
            } finally {
                $session->close();
            }
        } finally {
            $store->close();
        }
    }
}
